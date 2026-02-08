<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyUserController extends Controller
{
    public function index(Company $company)
    {
        $isCaptain = auth()->user()->isCaptainInCompany($company);
        $users = $company->users()->paginate(10);
        $availableUsers = User::whereDoesntHave('companies', function($query) use ($company) {
            $query->where('company_id', $company->id);
        })->get();

        return view('companies.users.index', compact('company', 'users', 'availableUsers', 'isCaptain'));
    }

    public function attach(Request $request, Company $company)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // determine 'is_captain' boolean based on CompanyUser record existence
        $companyHasUsers = CompanyUser::where('company_id', $company->id)->exists();
        if (!$companyHasUsers) {
            // first user becomes captain
            CompanyUser::create([
                'user_id' => $request->user_id,
                'company_id' => $company->id,
                'is_captain' => !$companyHasUsers,
            ]);
        } else {
            $canAttachUsers = auth()->user()->isCaptainInCompany($company);

            if (!$canAttachUsers) {
                abort(403, 'Unauthorized action.');
            }

            CompanyUser::create([
                'user_id' => $request->user_id,
                'company_id' => $company->id
            ]);
        }


        return redirect()->route('companies.users.index', $company)
            ->with('success', 'User assigned to company successfully.');
    }

    public function detach(Company $company, User $user)
    {
        $canDetachUsers = auth()->user()->isCaptainInCompany($company);

        if (!$canDetachUsers) {
            abort(403, 'Unauthorized action.');
        }

        CompanyUser::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->delete();

        return redirect()->route('companies.users.index', $company)
            ->with('success', 'User removed from company successfully.');
    }

    public function setCaptain(Company $company, User $user)
    {
        $canSetCaptain = auth()->user()->isCaptainInCompany($company);

        if (!$canSetCaptain) {
            abort(403, 'Unauthorized action.');
        }

        CompanyUser::where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->update(['is_captain' => true]);

        CompanyUser::where('company_id', $company->id)
            ->where('user_id', auth()->user()->id)
            ->update(['is_captain' => false]);

        return redirect()->route('companies.users.index', $company)
            ->with('success', 'Captain set successfully.');
    }
}

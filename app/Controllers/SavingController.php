<?php

namespace App\Controllers;
use App\Models\MemberSavingLoanModel;

class SavingAccountController extends BaseController
{
    public function show($memId = null)
    {
        if ($memId === null) {
            return redirect()->back()->with('error', 'Member ID is required');
        }

        $model = new MemberSavingLoanModel();
        $data['accounts'] = $model->GetSavingAccountsByMember($memId);
        $data['mem_id'] = $memId;

        return view('saving_accounts_view', $data);
    }
}

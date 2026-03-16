<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\PaymentVerificationEmail;
use App\Mail\QuotaAssignmentEmail;
use App\Models\AuctionSheetQuota;
use App\Models\AuctionSheetQuotaHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuctionSheetQuotaController extends Controller
{
    public function index(Request $request)
    {
        //$query = AuctionSheetQuota::with('user')->orderBy('id', 'desc');
        $query = AuctionSheetQuota::orderBy('id', 'desc');
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;

//            $query->whereHas('user', function($q) use ($search) {
//                $q->where('name', 'LIKE', "%{$search}%")
//                    ->orWhere('email', 'LIKE', "%{$search}%")
//                    ->orWhere('phone', 'LIKE', "%{$search}%");
//            });

            $query->where(function ($q) use ($search) {
                $q->where('user_snapshot->name', 'LIKE', "%{$search}%")
                    ->orWhere('user_snapshot->email', 'LIKE', "%{$search}%")
                    ->orWhere('user_snapshot->phone', 'LIKE', "%{$search}%");
            });

        }

        $quotas = $query->paginate(25);

        return view('admin.quota.index', compact('quotas'));
    }

    public function quotaForm()
    {
//        $users = User::whereDoesntHave('auctionSheetQuota')->where('blocked',0)->get();
//        return view('admin.quota.create',compact('users'));
        return view('admin.quota.create');
    }
    public function store(Request $request)
    {
        $request->merge([
            'quota' => (int) $request->input('quota'),
        ]);
        // Validate the request data
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'quota' => 'required|integer|min:1',
            'payment_method' => 'required|in:credit_card,bank_transfer,paypal,cash',
            'transaction_number' => 'required|string|max:100',
            'image1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'valid_date' => 'required|date|after_or_equal:today',
        ]);

        $user = User::findorfail($validated['user_id']);
        try {
            // Create the quota record
            $quota = AuctionSheetQuota::create([
                'user_id' => $validated['user_id'],
                'quota' => $validated['quota'],
                'total_quota'=>$validated['quota'],
                'payment_method' => $validated['payment_method'],
                'valid_date' => $validated['valid_date'],
                'transaction_number'=>$validated['transaction_number'],
                'user_snapshot' => [
                    'name' => isset($user->name) ? $user->name : null,
                    'email' => isset($user->email) ? $user->email : null,
                    'phone' => isset($user->phone) ? $user->phone : null,
                ],
            ]);
            $params['auction_sheet_quota_id']= $quota->id;
            $params['old_quota']= 0;
            $params['quota']= $validated['quota'];
            $params['valid_date']= $validated['valid_date'];
            $params['payment_method']= $validated['payment_method'];
            $params['payment_status']= 'paid';
            $params['transaction_number']= $validated['transaction_number'] ?? null;
            // Handle file uploads
            if ($request->hasFile('image1')) {
                $file1 = $request->file('image1');
                $fileName1 = time() . '_' . $file1->getClientOriginalName();
                $file1->move(public_path('uploads/auction/'), $fileName1);
                $params['image1'] = 'uploads/auction/' . $fileName1;
            }
            if ($request->hasFile('image2')) {
                $file2 = $request->file('image2');
                $fileName2 = time() . '_' . $file2->getClientOriginalName();
                $file2->move(public_path('uploads/auction/'), $fileName2);
                $params['image2'] = 'uploads/auction/' . $fileName2;
            }
            $histtory= AuctionSheetQuotaHistory::create($params);

            if($user->email){
                $data['name'] = $user->name;
                $data['image1'] = $params['image1'];
                $data['quota'] = $validated['quota'];
                $data['valid_date'] = $validated['valid_date'];
                $data['transaction_number'] = $validated['transaction_number'];
                try {
                    Mail::to($user->email)->send(new QuotaAssignmentEmail($data, 'Your Auction Sheet Verification Quota Has Been Assigned!'));
                } catch (\Exception $e) {
                    Log::info(exception_handler($e));
                }
            }
            return redirect()->route('quota.index')
                ->with('success', 'Quota created successfully!');

        } catch (\Exception $e) {

            return back()->withInput()
                ->with('error', 'Error creating quota: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        $quota = AuctionSheetQuota::findOrFail($id);
       // $users = User::where('blocked',0)->get();

        return view('admin.quota.edit', [
            'quota' => $quota,
            //'users' =>  $users
        ]);
    }
    public function update(Request $request, $id)
    {
        $request->merge([
            'quota' => (int) $request->input('quota'),
        ]);
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'quota' => 'required|integer|min:1',
            'payment_method' => 'required|in:credit_card,bank_transfer,paypal,cash',
            'transaction_number' => 'required|string|max:100',
            'image1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'valid_date' => 'required|date|after_or_equal:today',
        ]);

        $quota = AuctionSheetQuota::findOrFail($id);
        $oldquota = $quota->quota;
        $quota->update([
            'quota' => $request->quota,
            'total_quota'=>$request->quota,
            'payment_method' => $request->payment_method,
            'valid_date' => $request->valid_date,
            'transaction_number'=>$request->transaction_number
        ]);
        $quota->save();
        $params['auction_sheet_quota_id']= $id;
        $params['old_quota']= $oldquota;
        $params['quota']= $request['quota'];
        $params['valid_date']= $request['valid_date'];
        $params['payment_method']= $request['payment_method'];
        $params['payment_status']= 'paid';
        $params['transaction_number']= $request['transaction_number'] ?? null;
        // Handle file uploads
        if ($request->hasFile('image1')) {
            $file1 = $request->file('image1');
            $fileName1 = time() . '_' . $file1->getClientOriginalName();
            $file1->move(public_path('uploads/auction/'), $fileName1);
            $params['image1'] = 'uploads/auction/' . $fileName1;
        }
        if ($request->hasFile('image2')) {
            $file2 = $request->file('image2');
            $fileName2 = time() . '_' . $file2->getClientOriginalName();
            $file2->move(public_path('uploads/auction/'), $fileName2);
            $params['image2'] = 'uploads/auction/' . $fileName2;
        }
        $histtory= AuctionSheetQuotaHistory::create($params);
        $user = User::findorfail($quota->user_id);
        if($user->email){
            $data['name'] = $user->name;
            $data['image1'] = $params['image1'];
            $data['quota'] = $request['quota'];
            $data['valid_date'] = $request['valid_date'];
            $data['transaction_number'] = $request['transaction_number'];
            try {
                Mail::to($user->email)->send(new QuotaAssignmentEmail($data, 'Your Auction Sheet Verification Quota Has Been Updated!'));
            } catch (\Exception $e) {
                Log::info(exception_handler($e));
            }
        }

        return redirect()->route('quota.index')->with('success', 'Quota updated successfully.');
    }
    public function history($id)
    {
        $quota = AuctionSheetQuota::findOrFail($id);
        return view('admin.quota.history',compact('quota'));
    }
    public function search(Request $request)
    {
        $term = $request->get('search');
        $normalizedTerm = str_replace(' ', '', $term);

        $users = User::select('id', 'name', 'email', 'phone_national')
            ->whereDoesntHave('auctionSheetQuota')
            ->where('blocked', 0)
            ->where(function ($query) use ($normalizedTerm) {
                $query->where('name', 'like', "%$normalizedTerm%")
                    ->orWhere('email', 'like', "%$normalizedTerm%")
                    ->orWhereRaw("REPLACE(phone_national, ' ', '') LIKE ?", ["%$normalizedTerm%"]);
            })
            ->limit(20)
            ->get();

        return response()->json($users);
    }


}

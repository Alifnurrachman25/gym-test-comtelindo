<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use App\Models\Membership;
use App\Models\MembershipHistory;
use Illuminate\Http\Request;

class MemberController extends Controller
{

    public function index(Request $request)
    {
        $members = Member::with('membership')

            ->when($request->filled('search'), function ($query) use ($request) {

                $query->where(function ($query) use ($request) {

                    $query->where('name', 'like', "%{$request->search}%")
                        ->orWhere('phone', 'like', "%{$request->search}%");
                });
            })

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view('members.index', compact('members'));
    }


    public function create()
    {
        $memberships = Membership::orderBy('name')->get();

        return view('members.create', compact('memberships'));
    }

    public function store(StoreMemberRequest $request)
    {
        Member::create([

            'membership_id' => $request->membership_id,

            'name' => $request->name,

            'phone' => $request->phone,

            'address' => $request->address,

            'join_date' => $request->join_date,

            'subscription_end_date' => \Carbon\Carbon::parse($request->join_date)
                ->addMonth(),

            'status' => 'active',

        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member created successfully.');
    }

    public function edit(Member $member)
    {
        $memberships = Membership::orderBy('name')->get();

        return view(
            'members.edit',
            compact('member', 'memberships')
        );
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $oldMembership = $member->membership_id;

        $member->update($request->validated());

        if ($oldMembership != $request->membership_id) {

            MembershipHistory::create([

                'member_id' => $member->id,

                'old_membership_id' => $oldMembership,

                'new_membership_id' => $request->membership_id,

                'changed_at' => now(),

            ]);
        }

        return redirect()
            ->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}

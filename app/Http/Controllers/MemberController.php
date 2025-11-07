<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        $member = Member::create($request->all());

        // Log activity
        ActivityLog::log('create', $member, "Created new member: {$member->nama}");

        return redirect()->route('member.index')
            ->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        $oldData = $member->toArray();
        $member->update($request->all());

        // Log activity
        ActivityLog::log('update', $member, "Updated member: {$member->nama}", $oldData, $member->toArray());

        return redirect()->route('member.index')
            ->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $memberName = $member->nama;
        
        // Log activity before deletion
        ActivityLog::log('delete', $member, "Deleted member: {$memberName}");
        
        $member->delete();
        return redirect()->route('member.index')
            ->with('success', 'Member berhasil dihapus.');
    }
}

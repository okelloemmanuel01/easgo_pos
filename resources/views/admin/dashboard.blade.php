@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-600">Manage all shops and users</p>
    </div>
    


    <!-- Add New User -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Shop Owner</h2>
        <form method="POST" action="{{ route('admin.users.create') }}" class="flex gap-4" id="userForm">
            @csrf
            <div class="flex-1">
                <input type="email" name="email" placeholder="Email address" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex-1">
                <input type="text" name="password" placeholder="Password" id="passwordField"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="button" onclick="generatePassword()" class="text-white px-4 py-2 rounded-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                Generate
            </button>
            <button type="submit" class="text-white px-6 py-2 rounded-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                Add User
            </button>
        </form>
    </div>
    
    <!-- Users List -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Shop Owners</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Shop</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                                    @if(session('user_passwords.' . $user->id))
                                        <p class="text-xs text-blue-600 font-mono bg-blue-50 px-2 py-1 rounded mt-1">
                                            Password: {{ session('user_passwords.' . $user->id) }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->shop)
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $user->shop->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $user->shop->business_type }}</p>
                                    </div>
                                @else
                                    <span class="text-gray-400">Not set up</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if(($user->status ?? 'active') === 'frozen')
                                    <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                        Frozen
                                    </span>
                                @elseif($user->first_login)
                                    <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                        Pending Setup
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('admin.users.freeze', $user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-{{ ($user->status ?? 'active') === 'active' ? 'orange' : 'green' }}-600 hover:text-{{ ($user->status ?? 'active') === 'active' ? 'orange' : 'green' }}-800" title="{{ ($user->status ?? 'active') === 'active' ? 'Freeze' : 'Activate' }} Account">
                                            <i class="fas fa-{{ ($user->status ?? 'active') === 'active' ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" 
                                          onsubmit="return confirm('Reset password for this user?')" class="inline">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-800" title="Reset Password">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" 
                                          onsubmit="return confirm('Are you sure?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function generatePassword() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let password = '';
    for (let i = 0; i < 8; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('passwordField').value = password;
}
</script>
@endsection
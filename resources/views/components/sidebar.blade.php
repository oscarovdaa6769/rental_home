<aside class="flex flex-col gap-4 h-screen border-r border-gray-200 p-4 pt-6 fixed w-64">
    <h1 class="uppercase text-black text-center text-2xl font-display">Jinlong</h1>
    <div class="border-b border-gray-200"></div>
    <nav class="flex flex-col gap-2 items-center text-center">
        <a href="/admin/dashboard" class="group flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('admin/dashboard') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:home-angle-2-bold" class="text-xl"></iconify-icon>Dashboard</a>
        <a href="/properties" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('properties') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:home-smile-angle-bold" class="text-xl"></iconify-icon>Property</a>
        <a href="/tenant" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('tenant') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:users-group-two-rounded-bold" class="text-xl"></iconify-icon>Tenant</a>
        <a href="/maintenance" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('maintenance') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:settings-minimalistic-bold" class="text-xl"></iconify-icon>Maintenance</a>
        <a href="/lease" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('lease') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:document-text-bold" class="text-xl"></iconify-icon>Lease</a>
        <a href="/payment" class="group flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('payment') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:card-2-bold" class="text-xl"></iconify-icon>Payment</a>
    </nav>
    <div class="border-b border-gray-200"></div>
    <nav class="flex flex-col gap-2 items-center text-center">
        <a href="/settings" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('settings') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:settings-bold" class="text-xl"></iconify-icon>Settings</a>
        <a href="/help" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full {{ Request::is('help') ? 'bg-blue-500 text-white' : 'bg-gray-100 hover:bg-gray-200 text-black' }}"><iconify-icon icon="solar:question-circle-bold" class="text-xl"></iconify-icon>Help</a>
    </nav>
    <form method="POST" action="/logout" class="inline mt-auto">
        @csrf
        <button type="submit" class="flex items-center gap-5 px-6 py-3 rounded-2xl w-full bg-gray-100 hover:bg-gray-200 text-black"><iconify-icon icon="solar:logout-bold" class="text-xl"></iconify-icon>
            Logout
        </button>
    </form>
</aside>

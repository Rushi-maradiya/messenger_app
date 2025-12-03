<x-layouts.app :title="__('Dashboard')">
    
    <div class="py-12">
        <div class="max-w-7x1 mx-auto sm:px-6 lg:px-8">
            <div class="bg-dark overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white-900">
                    @foreach ($users as $user)
                      <p><a href="{{ route('chat', ['id' => $user->id]) }}">{{ $user->name }}</a></p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

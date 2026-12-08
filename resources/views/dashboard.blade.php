<x-layout>

    <main class="py-10">

        <h1 class="font-bold text-4xl text-center">Dashboard</h1>

        <a href="{{ route('habits.create') }}" class="p-2 border-2 bg-white font-bold block">
            Cadastrar Hábito
        </a>

        @session('success')
            <div>
                <p class="bg-green-100 border-2 border-green-400 text-green-700 p-3 mb-4">
                    {{ session('success') }}
                </p>
            </div>
        @endsession



        <div>
            <h2 class="text-xl mt-4">Listagem dos Hábitos</h2>

            <ul class="flex flex-col gap-2">
                @forelse ($habits as $habit)
                    <li class="pl-4">
                        <div class="flex gap-2 items-center">
                            <p class="font-bold text-xl">
                                - {{ $habit->name }}
                            </p>
                            <p>
                                [{{ $habit->habitLogs->count() }}]
                            </p>
                            <form action="{{ route('habits.destroy', $habit) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white p-1 hover:opacity-50 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#fff"
                                        viewBox="0 0 256 256">
                                        <path
                                            d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z">
                                        </path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="pl-4">
                        <p>Nenhum hábito cadastrado.</p>
                    </li>
                    <a href="{{ route('habits.create') }}" class="bg-white p-2 border-2">Cadastrar hábito</a>
                @endforelse
            </ul>
        </div>

    </main>

</x-layout>

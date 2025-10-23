<x-app-layout>
    <x-slot name="header">
        <div class="row">
            <div class="col-4">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Produtos
                </h2>
            </div>

            <div class="col-6">
                <form action="">
                    <div class="input-group" style="position: relative;">
                        <input type="text" class="form-control rounded-start" placeholder="Buscar">
                        <button class="btn btn-secondary rounded-end" type="submit" style="position: absolute; right: 0; top: 0; bottom: 0;">
                            <i class="fas fa-search text-white"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </x-slot>

    <div class="py-3">
        <div class="max-w-8xl mx-auto sm:px-2 lg:px-2">
            <div class=".bg-body-secondary dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="row">

                        @foreach($produtos as $K => $prod)
                        <div class="col-3 mb-5 p-4">
                            <div class="card shadow-lg dark:bg-gray-800" >
                                    <img src="{{ asset($prod->foto) }}"  class="card-img-top" style="height: 250px;">
                                    <div class="card-body text-center">
                                        <strong class="card-title text-light" style="font-size:18px;">{{ $prod->nome }} -  R${{$prod->valor}}</strong><br><br>
                                        <a href="{{route('produtos.adicionar_carrinho', ['id' => $prod->id] )}}" class="btn btn-sm btn-secondary">Adicionar Item</a>
                                    </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{$cat_atual->categoria}}
        </h2>
    </x-slot>

    <div class="py-3">
        <div class="max-w-8xl mx-auto sm:px-2 lg:px-2">
            <div class=".bg-body-secondary dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                
                <div class="row">
                    <div class="col-3 mt-4 ">
                            @foreach($categorias as $k => $cat)
                            <div class="row list-group my-1">
                                <a href="{{route('categorias.tipo', ['id' => $cat->id] )}}"
                                class="list-group-item @if($id == $cat->id) active @endif">{{$cat->categoria}}</a>
                                
                            </div>
                            @endforeach
                    </div>
                    <div class="col-9">
                            
                            <div class="row">
                                @foreach($produtos as $k => $prod)
                                <div class="col-4 p-3">
                                        <div class="card" >
                                            <img src="{{ asset($prod->foto) }}"  class="card-img-top" style="height: 250px;">
                                            <div class="card-body text-center">
                                                <strong class="card-title" style="font-size:18px;">{{ $prod->nome }} -  R${{$prod->valor}}</strong><br><br>
                                                <a href="{{route('produtos.adicionar_carrinho', ['id' => $prod->id] )}}" class="btn btn-sm btn-secondary">Adicionar Item</a>
                                            </div>
                                        </div>
                                </div>
                                @endforeach
                            </div> 
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

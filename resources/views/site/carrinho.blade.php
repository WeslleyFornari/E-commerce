<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Carrinho
    </h2>
</x-slot>

<div class="py-3">
    <div class="max-w-8xl mx-auto sm:px-2 lg:px-2">
        <div class=".bg-body-secondary dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

            <div class="col-12">
            @if($carrinho->isNotEmpty())
                <table class="table-fixed bg-gray-800 w-full">
                    <thead>
                        <tr class="border-b border-gray-600">

                            <th class="w-1/4">Nome</th>
                            <th class="w-1/8">Foto</th>
                            <th class="w-1/8">Valor</th>
                            <th class="w-1/2">Descrição</th>
                            <th class="w-1/8 text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($carrinho as $k => $car)
                        <tr class="border-b border-gray-600">
                            <td class="w-1/4 py-3">{{$car->produto->nome}}</td>
                            <td class="w-1/8 py-3"><img src="{{ asset($car->produto->foto) }}" style="height:40px" alt=""></td>
                            <td class="w-1/8 py-3">{{$car->produto->valor}}</td>
                            <td class="w-1/2 py-3">{{$car->produto->descricao}}</td>
                            <th class="w-1/8 py-3 text-center"><a href="{{ route('produtos.excluir_carrinho', ['id' => $car->id] )}}"><i class="fas fa-trash"></i></a></th>
                        </tr>
                        @php $total += $car->valor; @endphp
                        @endforeach
                    </tbody>
                    <tfooter>
                        <tr>
                            <td class="w-1/2 py-4" colspan="5">
                                Total do carrinho: R$ {{$total}}
                            </td>
                        </tr>
                    </tfooter>
                </table>

                <div class="row">
                    <div class="col-2">
                        <form action="{{ route('produtos.finalizar_carrinho') }}" method="POST">
                        @csrf
                        <input type="hidden" name="session_id" value="{{ Session::getId() }}">
                        <input type="submit" value="Finalizar Compra" class="btn btn-lg btn-success mb-4 mt-2">
                        </form>
                    </div>
                    <div class="col-2">
                        <a href="#" class="btn btn-lg btn-primary mt-2">Pagar</a>
                    </div>
                </div>


                @else
                <div class="mb-4">Nenhum item encontrado</div>
                @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>
</div>
</x-app-layout>

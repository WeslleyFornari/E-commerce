<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
           Minhas Compras
        </h2>
    </x-slot>

    <div class="py-3">
        <div class="max-w-8xl mx-auto sm:px-2 lg:px-2">
            <div class=".bg-body-secondary dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                   
                <div class="col-12">
            
                <table class="table-fixed bg-gray-800 w-full">
                    <thead>
                        <tr class="border-b border-gray-600">  
                            <th class="w-1/8 py-3">Pedido</th>
                            <th class="w-1/4 py-3">Data da Compra</th>
                            <th class="w-1/4">Situação</th>
                           
                            <th class="w-1/8 text-center">Detalhes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidos as $ped)
                     
                        <tr>
                            <td class="w-1/8 py-2">{{ $ped->id }}</td>
                            <td class="w-1/4">{{ $ped->data_pedido->format("d/m/Y H:i") }}</td>
                            <td class="w-1/4">{{ $ped->status }}</td>
                           
                            <th class="w-1/8 text-center">
                                <a href="{{route('pedidos.detalhes', $ped->id) }}" class="btn btn-sm btn-light infocompra">
                                <i class="fas fa-shopping-basket"></i></a>
                            </th>
                        </tr>
                       @endforeach
                    </tbody>
                    <tfooter>
                        <tr>
                            <td class="w-1/2 py-4" colspan="5">
                               
                            </td>
                        </tr>
                    </tfooter>
                </table>


                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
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

    <!-- Modal DEtalhes -->
    <div class="modal fade" id="modalCompra2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detalhes da Compra</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                       
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
        </div>
</div>

</x-app-layout>

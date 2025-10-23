

<div class="row text-uppercase fs-7 fw-bold mb-3">

    <div class="col-3">
        <label for="">Produto</label>
    </div>
    <div class="col-3">
         <label for="">Quantidade</label>
    </div>
    <div class="col-3">
         <label for="">Valor R$</label>
    </div>
    <div class="col-3">
        <label for="">Data Pedido</label>
    </div>

</div>

@foreach($lista as $k => $itens)
<div class="row">

    <div class="col-3">
        {{ $itens->produto->nome}}
    </div>
    <div class="col-3">
         {{ $itens->quantidade}}
    </div>
    <div class="col-3">
         {{ $itens->valor }}
    </div>
    <div class="col-3">
          {{ $itens->data_item->format('d/m/Y H:i') }}
    </div>
    
</div>
@endforeach
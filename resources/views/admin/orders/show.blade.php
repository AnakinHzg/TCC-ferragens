@extends("layouts.admin")

@section("title", "Detalhes do Pedido #" . $order->order_number)
@section("page-title", "Detalhes do Pedido")

@section("content")
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Pedido #{{ $order->order_number }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Data do Pedido:</strong> {{ $order->created_at->format("d/m/Y H:i") }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $order->status == "pending" ? "warning" : ($order->status == "confirmed" ? "info" : ($order->status == "processing" ? "primary" : ($order->status == "shipped" ? "secondary" : ($order->status == "delivered" ? "success" : "danger")))) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Cliente:</strong> {{ $order->user->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Email do Cliente:</strong> {{ $order->user->email }}
                    </div>
                </div>
                <hr>
                <h6>Itens do Pedido</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>SKU</th>
                                <th>Preço Unitário</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->sku }}</td>
                                <td>R$ {{ number_format($item->price, 2, ",", ".") }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>R$ {{ number_format($item->price * $item->quantity, 2, ",", ".") }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total:</th>
                                <th>R$ {{ number_format($order->total, 2, ",", ".") }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Endereço de Entrega</h5>
            </div>
            <div class="card-body">
                <p class="mb-1">{{ $order->shipping_address->address }}</p>
                <p class="mb-1">{{ $order->shipping_address->city }}, {{ $order->shipping_address->state }} - {{ $order->shipping_address->zip_code }}</p>
                <p class="mb-1">{{ $order->shipping_address->country }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Ações do Pedido</h5>
            </div>
            <div class="card-body">
                <form id="updateStatusForm" method="POST" action="{{ route("admin.orders.status", $order->id) }}">
                    @csrf
                    @method("PUT")
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">Alterar Status</label>
                        <select class="form-select" id="statusSelect" name="status">
                            <option value="pending" {{ $order->status == "pending" ? "selected" : "" }}>Pendente</option>
                            <option value="confirmed" {{ $order->status == "confirmed" ? "selected" : "" }}>Confirmado</option>
                            <option value="processing" {{ $order->status == "processing" ? "selected" : "" }}>Processando</option>
                            <option value="shipped" {{ $order->status == "shipped" ? "selected" : "" }}>Enviado</option>
                            <option value="delivered" {{ $order->status == "delivered" ? "selected" : "" }}>Entregue</option>
                            <option value="cancelled" {{ $order->status == "cancelled" ? "selected" : "" }}>Cancelado</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Atualizar Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push("scripts")
<script>
    document.getElementById("updateStatusForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const status = formData.get("status");

        fetch(form.action, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content"),
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, "success");
                location.reload();
            } else {
                showNotification(data.message, "error");
            }
        })
        .catch(error => {
            console.error("Erro:", error);
            showNotification("Erro ao atualizar status do pedido", "error");
        });
    });
</script>
@endpush



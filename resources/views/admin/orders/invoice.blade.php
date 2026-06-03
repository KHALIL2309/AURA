<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Facture ORD-{{ $order->id }}</title>
    <style>
        /* استخدام خطوط تدعمها المكتبة بشكل ممتاز */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #4f46e5; margin: 0; font-size: 28px; letter-spacing: 1px; }
        .details { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .details td { padding: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #e5e7eb; padding: 12px; text-align: left; }
        .table th { background-color: #4f46e5; color: #ffffff; text-transform: uppercase; font-size: 12px; }
        .total { font-size: 18px; font-weight: bold; text-align: right; margin-top: 20px; color: #111827; padding: 15px; background-color: #f3f4f6; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Boutique AURA</h1>
        <p><strong>Facture N°:</strong> #ORD-{{ $order->id }}</p>
        <p><strong>Date de commande:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <table class="details">
        <tr>
            <td><strong>Client :</strong> {{ $order->user->name ?? 'Client supprimé' }}</td>
            <td><strong>Téléphone :</strong> {{ $order->phone }}</td>
        </tr>
        <tr>
            <td><strong>Ville :</strong> {{ $order->city }}</td>
            <td><strong>Paiement :</strong> {{ $order->payment_method === 'cod' ? 'Paiement à la livraison (COD)' : 'Paiement en ligne' }}</td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix Unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Produit non disponible' }}</td>
                    <td>{{ number_format($item->price, 2) }} MAD</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price * $item->quantity, 2) }} MAD</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Général : {{ number_format($order->total_amount, 2) }} MAD
    </div>

</body>
</html>
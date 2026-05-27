<x-app-layout>

    <div class="p-6">

        @if(session('success'))
            <div style="
                background:#d1fae5;
                color:#065f46;
                padding:12px;
                border-radius:10px;
                margin-bottom:15px;
            ">
                {{ session('success') }}
            </div>
        @endif

        <h1 style="font-size:30px; margin-bottom:20px;">
            Movimientos
        </h1>

        <form action="/movements" method="POST">

            @csrf

            <div style="margin-bottom:15px;">

                <label>Warehouse ID</label><br>

                <input
                    type="number"
                    name="warehouse_id"
                    required
                    style="
                        border:1px solid #ccc;
                        padding:10px;
                        border-radius:8px;
                        width:300px;
                    "
                >

            </div>

            <button
                type="submit"
                style="
                    background:#3b82f6;
                    color:white;
                    padding:10px 20px;
                    border:none;
                    border-radius:8px;
                "
            >
                Registrar Movimiento
            </button>

        </form>

    </div>

</x-app-layout>

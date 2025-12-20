<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkingExpress - Don Ramiro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilo para la imagen de fondo con capa oscura */
        body {
            background-image: linear-gradient(rgba(241, 245, 249, 0.9), rgba(241, 245, 249, 0.9)), 
                              url('https://images.unsplash.com/photo-1506521781263-d8422e82f27a?q=80&w=2070&auto=format&fit=crop');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }
        .card-vehicle:hover { transform: translateY(-5px); transition: all 0.3s ease; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-fade-in { animation: fade-in 0.5s ease-out; }
    </style>
</head>
<body class="font-sans pb-10">

    <nav class="bg-gradient-to-r from-blue-700 to-blue-900 p-4 shadow-xl mb-8 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center text-white">
            <h1 class="text-2xl font-black tracking-tighter italic">
                <i class="fas fa-parking text-yellow-400"></i> PARKING<span class="font-light">EXPRESS</span>
            </h1>
            <div class="flex flex-col items-end">
                <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] uppercase font-bold border border-white/30">
                    <i class="fas fa-user-circle mr-1 text-yellow-400"></i> Don Ramiro
                </span>
                <span id="reloj" class="text-white font-mono font-bold text-sm mt-1">00:00:00 AM</span>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        
        @if(session('success'))
            <div class="bg-green-600 text-white p-4 rounded-xl mb-6 shadow-lg flex items-center animate-fade-in">
                <i class="fas fa-check-circle mr-3 text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-2xl p-6 mb-10 border-b-4 border-blue-600">
            <h2 class="text-xs font-black mb-4 text-blue-800 uppercase tracking-widest flex items-center">
                <i class="fas fa-plus-circle mr-2 text-blue-600"></i> Registro de Entrada (Ecuador)
            </h2>
            <form action="{{ route('vehicles.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <div class="relative">
                    <i class="fas fa-id-card absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" name="placa" placeholder="PLACA" required class="w-full border-2 border-white p-2 pl-10 rounded-xl uppercase font-black text-lg shadow-sm focus:border-blue-500 outline-none transition">
                </div>
                <div class="relative">
                    <i class="fas fa-car absolute left-3 top-3 text-gray-400"></i>
                    <select name="tipo" class="w-full border-2 border-white p-2 pl-10 rounded-xl font-bold text-gray-700 shadow-sm focus:border-blue-500 outline-none appearance-none cursor-pointer">
                        <option value="carro">Carro</option>
                        <option value="moto">Moto</option>
                        <option value="camioneta">Camioneta</option>
                    </select>
                </div>
                <input type="text" name="dueno" placeholder="Propietario" class="border-2 border-white p-2 rounded-xl shadow-sm focus:border-blue-500 outline-none font-semibold">
                <input type="text" name="observacion" placeholder="¿Rayones?" class="border-2 border-white p-2 rounded-xl shadow-sm focus:border-blue-500 outline-none italic">
                
                <button type="submit" class="md:col-span-4 bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg shadow-blue-400/30 transition-all flex justify-center items-center space-x-2">
                    <i class="fas fa-sign-in-alt"></i> 
                    <span>REGISTRAR INGRESO</span>
                </button>
            </form>
        </div>

        <div class="mb-12">
            <h2 class="text-xl font-black text-slate-800 mb-6 px-2 flex items-center drop-shadow-sm">
                <span class="bg-green-500 w-3 h-3 rounded-full mr-2 animate-pulse shadow-green-400 shadow-lg"></span>
                VEHÍCULOS EN EL INTERIOR 
                <span class="ml-3 bg-blue-600 text-white px-3 py-1 rounded-md text-xs shadow-md">{{ $activos->count() }}</span>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($activos as $v)
                    <div class="card-vehicle bg-white/90 backdrop-blur-sm border-t-4 border-green-500 rounded-2xl shadow-xl p-5 flex justify-between items-center animate-fade-in">
                        <div>
                            <div class="text-[10px] font-black text-blue-400 uppercase mb-1">{{ $v->tipo }}</div>
                            <div class="text-3xl font-black text-slate-800 leading-none tracking-tight">{{ $v->placa }}</div>
                            
                            <div class="mt-3 flex flex-col text-blue-700 font-bold text-[10px] bg-blue-100/50 px-2 py-1 rounded-lg border border-blue-200">
                                <span><i class="far fa-calendar-alt mr-1"></i> {{ $v->hora_entrada->format('d/m/Y') }}</span>
                                <span><i class="far fa-clock mr-1"></i> {{ $v->hora_entrada->format('h:i A') }}</span>
                            </div>

                            @if($v->dueno)
                                <div class="text-[10px] text-slate-500 mt-2 font-bold"><i class="fas fa-user mr-1 text-slate-400"></i> {{ strtoupper($v->dueno) }}</div>
                            @endif
                        </div>
                        <div class="flex flex-col space-y-2">
                            <form action="{{ route('vehicles.salida', $v) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-3 rounded-xl text-xs font-black shadow-lg shadow-orange-300/40 transition-colors w-full">
                                    SALIDA
                                </button>
                            </form>
                            <a href="{{ route('vehicles.edit', $v) }}" class="bg-white hover:bg-slate-100 text-slate-400 py-2 rounded-xl text-center text-[10px] font-black transition border border-slate-200 shadow-sm">
                                <i class="fas fa-edit"></i> EDITAR
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-3 text-center py-10 bg-white/50 backdrop-blur-sm rounded-2xl border-2 border-dashed border-slate-300">
                        <i class="fas fa-car-side text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500 font-medium italic">No hay vehículos en el interior.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-slate-900/10 backdrop-blur-md rounded-3xl p-6 border border-white/20 shadow-2xl">
            <h2 class="text-sm font-black text-slate-700 mb-4 px-2 uppercase tracking-widest">
                <i class="fas fa-history mr-2"></i> Salidas Recientes (Hoy)
            </h2>
            <div class="overflow-hidden rounded-2xl shadow-lg bg-white/95">
                <table class="w-full text-left">
                    <thead class="bg-slate-800 text-white uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-4">Vehículo</th>
                            <th class="p-4 text-center">Entrada</th>
                            <th class="p-4 text-center">Salida</th>
                            <th class="p-4 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($recientes as $h)
                        <tr class="hover:bg-blue-50/50 transition">
                            <td class="p-4">
                                <div class="font-black text-slate-800 uppercase">{{ $h->placa }}</div>
                                <div class="text-[9px] text-slate-500 font-bold">{{ $h->observacion ?? 'Sin obs.' }}</div>
                            </td>
                            <td class="p-4 text-center text-[10px] font-bold text-slate-500">
                                {{ $h->hora_entrada->format('d/m') }} <br> {{ $h->hora_entrada->format('h:i A') }}
                            </td>
                            <td class="p-4 text-center text-[10px] font-black text-orange-600">
                                {{ $h->hora_salida->format('d/m') }} <br> {{ $h->hora_salida->format('h:i A') }}
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('vehicles.destroy', $h) }}" method="POST" onsubmit="return confirm('¿Eliminar del registro?')">
                                    @csrf @method('DELETE')
                                    <button class="text-slate-300 hover:text-red-500 transition-colors p-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function actualizarReloj() {
            const ahora = new Date();
            const opciones = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
            document.getElementById('reloj').innerText = ahora.toLocaleTimeString('es-EC', opciones);
        }
        setInterval(actualizarReloj, 1000);
        actualizarReloj();
    </script>
</body>
</html>
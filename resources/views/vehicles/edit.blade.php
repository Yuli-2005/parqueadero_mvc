<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vehículo - ParkingExpress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-image: linear-gradient(rgba(241, 245, 249, 0.8), rgba(241, 245, 249, 0.8)), 
                              url('https://images.unsplash.com/photo-1506521781263-d8422e82f27a?q=80&w=2070&auto=format&fit=crop');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="font-sans pb-10">

    <nav class="bg-gradient-to-r from-blue-700 to-blue-900 p-4 shadow-xl mb-8">
        <div class="container mx-auto text-white">
            <h1 class="text-xl font-black uppercase tracking-tighter">
                <i class="fas fa-edit text-yellow-400"></i> Corregir Registro
            </h1>
        </div>
    </nav>

    <div class="container mx-auto px-4 max-w-lg">
        
        <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-8 border-t-8 border-blue-600">
            <h2 class="text-gray-400 font-black mb-6 uppercase text-[10px] tracking-[0.2em] text-center">
                Actualizar información del vehículo
            </h2>

            <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[10px] font-black text-blue-600 mb-1 ml-1 uppercase">Número de Placa</label>
                    <div class="relative">
                        <i class="fas fa-id-card absolute left-4 top-4 text-gray-300"></i>
                        <input type="text" name="placa" value="{{ $vehicle->placa }}" required 
                               class="w-full border-2 border-slate-100 p-3 pl-10 rounded-2xl uppercase font-black text-2xl shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-blue-600 mb-1 ml-1 uppercase">Tipo de Vehículo</label>
                    <div class="relative">
                        <i class="fas fa-car absolute left-4 top-4 text-gray-300"></i>
                        <select name="tipo" class="w-full border-2 border-slate-100 p-3 pl-10 rounded-2xl font-bold text-gray-700 shadow-sm focus:border-blue-500 outline-none bg-white cursor-pointer appearance-none">
                            <option value="carro" {{ $vehicle->tipo == 'carro' ? 'selected' : '' }}>Carro</option>
                            <option value="moto" {{ $vehicle->tipo == 'moto' ? 'selected' : '' }}>Moto</option>
                            <option value="camioneta" {{ $vehicle->tipo == 'camioneta' ? 'selected' : '' }}>Camioneta</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-blue-600 mb-1 ml-1 uppercase">Dueño / Propietario</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-4 text-gray-300"></i>
                        <input type="text" name="dueno" value="{{ $vehicle->dueno }}" 
                               class="w-full border-2 border-slate-100 p-3 pl-10 rounded-2xl font-semibold shadow-sm focus:border-blue-500 outline-none bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-blue-600 mb-1 ml-1 uppercase">Observaciones Técnicas</label>
                    <textarea name="observacion" rows="3" 
                              class="w-full border-2 border-slate-100 p-4 rounded-2xl shadow-sm focus:border-blue-500 outline-none bg-white italic text-gray-600">{{ $vehicle->observacion }}</textarea>
                </div>

                <div class="flex flex-col gap-3 pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-blue-500/30 transition-all uppercase tracking-widest flex justify-center items-center">
                        <i class="fas fa-save mr-2"></i> Guardar Cambios
                    </button>
                    
                    <a href="{{ route('vehicles.index') }}" class="text-center text-slate-400 font-bold text-xs hover:text-slate-600 py-2 transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Cancelar y volver al inicio
                    </a>
                </div>
            </form>
        </div>

        <p class="text-center text-slate-400 text-[10px] mt-8 font-medium uppercase tracking-widest">
            ParkingExpress v2.0 &bull; Sistema de Gestión para Don Ramiro
        </p>
    </div>
</body>
</html>
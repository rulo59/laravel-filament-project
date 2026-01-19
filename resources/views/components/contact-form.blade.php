@php
    $title = \App\Models\Setting::get('contact_title', 'Contáctanos');
    $subtitle = \App\Models\Setting::get('contact_subtitle', 'Déjanos un mensaje y te responderemos pronto');
@endphp

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h2>
                <p class="text-gray-600">{{ $subtitle }}</p>
            </div>

            <form action="/contacto" method="POST" class="bg-white rounded-lg shadow-lg p-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nombre *</label>
                        <input type="text"
                               name="nombre"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Teléfono</label>
                        <input type="tel"
                               name="telefono"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                    <input type="email"
                           name="email"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Asunto</label>
                    <input type="text"
                           name="asunto"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Mensaje *</label>
                    <textarea name="mensaje"
                              required
                              rows="5"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition resize-none"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition font-semibold text-lg">
                    Enviar Mensaje
                </button>
            </form>
        </div>
    </div>
</section>

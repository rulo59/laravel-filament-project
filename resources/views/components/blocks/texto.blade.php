@props(['data'])

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto prose prose-lg">
            {!! $data['contenido'] ?? '' !!}
        </div>
    </div>
</section>

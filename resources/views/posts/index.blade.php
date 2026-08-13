<x-layout>

    <div class="container py-5">

        <h1 class="mb-4">Tutti gli articoli</h1>

        <a href="/posts/create" class="btn btn-success mb-4">
            Crea nuovo articolo
        </a>

        <div class="row">

            @foreach ($posts as $post)

                <div class="col-md-4 mb-4">

                    <div class="card h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $post->title }}
                            </h5>

                            <p class="card-text">
                                {{ $post->description }}
                            </p>

                            <p class="fw-bold">
                                € {{ $post->price }}
                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</x-layout>
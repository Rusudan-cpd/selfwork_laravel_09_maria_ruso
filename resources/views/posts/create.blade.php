<x-layout>

    <div class="container py-5">

        <h1 class="mb-4">Crea un nuovo articolo</h1>

          <form action="/posts" method="POST">
              @csrf
              
            <div class="mb-3">
                <label for="title" class="form-label">Titolo</label>
                <input type="text" class="form-control" id="title" name="title">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descrizione</label>
                <textarea class="form-control" id="description" name="description" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Prezzo</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01">
            </div>

            <button type="submit" class="btn btn-primary">
                Salva articolo
            </button>

        </form>

    </div>

</x-layout>
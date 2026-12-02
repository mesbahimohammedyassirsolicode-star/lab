<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js" defer></script>
</head>
<body>
    <main x-data="{
        categories: {{ json_encode($categories) }},
        editUrl: '{{ route('categories.edit', 'ID') }}',
        destroyUrl: '{{ route('categories.destroy', 'ID') }}'
    }">
        <h1>Liste des catégories</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        <p><a href="{{ route('categories.create') }}">Ajouter une catégorie</a></p>

        <template x-if="categories.length === 0">
            <p>Aucune catégorie n'a encore été ajoutée.</p>
        </template>

        <table x-show="categories.length > 0" x-cloak>
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Description</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="categorie in categories" :key="categorie.id">
                    <tr>
                        <td x-text="categorie.nom"></td>
                        <td x-text="categorie.description || 'Aucune description'"></td>
                        <td>
                            <a :href="editUrl.replace('ID', categorie.id)">Modifier</a>
                            <form :action="destroyUrl.replace('ID', categorie.id)" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories API</title>
    <style>[x-cloak] { display: none !important; }</style>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js" defer></script>
</head>
<body>
    <main x-data="{
        categories: [],
        loading: true,
        error: null,
        async loadCategories() {
            try {
                const response = await fetch('/api/categories');

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                this.categories = await response.json();
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        }
    }" x-init="loadCategories()">

        <h1>Categories</h1>

        <p x-show="loading" x-cloak>Loading...</p>
        <p x-show="error" x-text="error" role="alert"></p>

        <p x-show="!loading && !error && categories.length === 0">
            No category yet.
        </p>

        <ul x-show="categories.length > 0" x-cloak>
            <template x-for="categorie in categories" :key="categorie.id">
                <li>
                    <strong x-text="categorie.nom"></strong>
                    <span x-text="categorie.description || 'No description'"></span>
                </li>
            </template>
        </ul>
    </main>
</body>
</html>

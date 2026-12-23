<x-Layout>
    <div class="page-header">
        <div>
            <h1>Categories</h1>
            <p>Browse and manage item categories</p>
        </div>
        @can('categories.create')
            <a class="btn" href="{{ route('category.create') }}">Add Category</a>
        @endcan
    </div>

    @if ($categories->isEmpty())
        <section class="content-card empty-state">
            <strong>No categories found</strong>
            <p>Create a category to organize your items.</p>
        </section>
    @else
        @can('categories.delete')
            <x-bulk-delete-form id="bulk-delete-categories" :action="route('bulkDelete', ['entity' => 'category'])" label="categories" />
        @endcan
        <section class="directory-card-grid" aria-label="Categories">
            @foreach ($categories as $category)
                <article class="directory-card">
                    <a class="directory-card-main" href="{{ route('category.show', $category) }}">
                        <span class="directory-card-icon category-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 5h10l6 7-8 8-8-8V5Z"/><circle cx="9" cy="10" r="1.5"/></svg>
                        </span>
                        <span class="directory-card-copy">
                            <strong>{{ $category->name }}</strong>
                            <small>Item category</small>
                        </span>
                        <svg class="directory-card-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <p class="directory-card-description">{{ $category->description ?: 'No description provided.' }}</p>
                    <div class="directory-card-actions">
                        @can('categories.delete')
                            <x-bulk-delete-checkbox form="bulk-delete-categories" :value="$category->id" :label="$category->name" />
                        @endcan
                        @can('categories.edit')
                            <a class="warningbtn" href="{{ route('category.edit', $category) }}">Edit</a>
                        @endcan
                        @can('categories.delete')
                            <form action="{{ route('category.destroy', $category) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</x-Layout>

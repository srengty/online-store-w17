<x-layout title="Category List">
    <h4>Category List</h4>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Note</th>
                <th>Available</th>
                <th>Products</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->category }}</td>
                <td>{{ $c->note }}</td>
                <td>{{ $c->available_from . " - " . $c->available_to }}</td>
                <td>{{ $c->products_count??'0' }}</td>
                <td>
                    <a href="{{ route('categories.edit',$c->id) }}">Edit</a>
                    <a href="{{ route('categories.destroy',$c->id) }}">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {{ $categories->links() }}
    </div>
</x-layout>
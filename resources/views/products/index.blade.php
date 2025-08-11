<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Index</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>

<body>
  <div class="container">
    <h1>Product Index</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Add New</a>
    <table class="table table-hover">
      <thead class="table table-primary">
        <tr>
          <th>PID</th>
          <th>Tilte</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table">
        @foreach ($products as $p)
          <tr>
            <td>{{ $p->pid }}</td>
            <td>{{ $p->title }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->qty }}</td>
            <td>
              <a href="{{ route('products.show', $p->pid) }}" class="btn btn-primary">View</a>
              <a href="{{ route('products.edit', $p->pid) }}" class="btn btn-secondary">Edit</a>
              <form id="delete-form-{{ $p->pid }}" method="POST"
                action="{{ route('products.destroy', $p->pid) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $p->pid }})">
                  Delete
                </button>
              </form>

            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $products->links('pagination::bootstrap-5') }}
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function confirmDelete(itemId) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Confirm Delete'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + itemId).submit();
        }
      });
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <!-- End of JS -->
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <h1>View Product</h1>
    <label for="name">Title</label>
      <input type="text" name="title" class="form-control" 
        id="" value="{{ $product->title }}" readonly>

      <label for="price">Price</label>
      <input type="text" name="price" class="form-control" 
        id="" value="{{ $product->price }}" readonly>

      <label for="qty">Quantity</label>
      <input type="text" name="qty" class="form-control" 
        id="" value="{{ $product->qty }}" readonly>

  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>

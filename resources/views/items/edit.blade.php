<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <title>Edit Item - ExperienceHub</title>
</head>
<body class="login-page">

<div class="auth-container">
  <div class="auth-card">

    <h2>Edit Item</h2>

    <form method="POST" action="/items/{{ $item->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ $item->title }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required>{{ $item->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ $item->price }}" required>
        </div>

        <div class="form-group">
            <label>Experience</label>
            <textarea name="experience" required>{{ $item->experience }}</textarea>
        </div>

        <div class="form-actions">
            <a href="/items" class="add-item-btn" style="margin-right:auto;">Cancel</a>
            <button type="submit">Update Item</button>
        </div>
    </form>

  </div>
</div>

</body>
</html>

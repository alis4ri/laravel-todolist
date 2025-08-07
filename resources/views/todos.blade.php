<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    </head>
<body>
    <h1><ins>Görev Ekle</ins></h1>
    <h3><ins><span> Görevler </span></ins></h3>

    <form action="{{ route('todos.store') }}" method="POST">
    @csrf <input type="text" name="title" placeholder="Görev başlığı girin">
    <input type="reset">
    <button type="submit">Ekle</button>

</form>
  <table border="1" cellpadding="5" cellspacing="2">
        <thead>
            <tr>
                <th>Görev Başlığı</th>
                <th>Oluşturulma Tarihi</th>
                <th>İşlemler</th> </tr>
        </thead>
   <tbody>
    @foreach ($tasks as $task)
    <tr>
        <td>{{ $task->title }}</td>
        <td>{{ $task->created_at->format('d/m/Y') }}</td>
        <td>
            <a href="{{ route('todos.destroy', $task->id) }}" class="delete-btn">Sil</a>
        </td>
    </tr>
    @endforeach
</tbody>
    </body>
</html>
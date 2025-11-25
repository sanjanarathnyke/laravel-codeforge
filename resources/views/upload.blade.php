<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Upload CSV - Barcode Labels</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="p-8">
  <div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Upload product CSV</h1>

    @if ($errors->any())
      <div class="mb-4 text-red-600">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('barcodecsvlabels.upload.handle') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-4">
        <label for="csv_file" class="block text-sm font-medium text-gray-700">Upload Excel/CSV File</label>
        <input type="file" name="csv_file" id="csv_file" accept=".xlsx,.xls,.csv,.txt" required
               class="mt-1 block w-full text-sm text-gray-500
                      file:mr-4 file:py-2 file:px-4
                      file:rounded-full file:border-0
                      file:text-sm file:font-semibold
                      file:bg-indigo-50 file:text-indigo-700
                      hover:file:bg-indigo-100">
      </div>

      <div class="flex space-x-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Upload & Generate</button>
      </div>
    </form>

    <p class="mt-4 text-sm text-gray-600">CSV may contain headers. Only the <strong>name</strong> column is required. If there is a <strong>qty</strong> column numeric values will generate that many copies of the label.</p>
  </div>
</body>
</html>

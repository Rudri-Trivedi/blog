<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

  <title>Document</title>
</head>

<body>
  <form class="w-full max-w-sm mx-auto p-6 bg-white rounded shadow-md" method="POST" action="httpMethod">
  @csrf  
  <!-- put and delete method use karavi hoy to. -->
  <!-- {{ method_field(method: 'PUT') }} -->
  <div class="mb-4">
      <label for="name" class="block text-gray-700 text-sm font-bold mb-2">
        Name
      </label>
      <input type="text" id="name" name="name"
        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
        placeholder="Enter your name" />
    </div>
    <div class="mb-6">
      <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
        Password
      </label>
      <input type="password" id="password" name="password"
        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline"
        placeholder="Enter your password" />
    </div>
    <div class="flex items-center justify-between">
      <button type="submit"
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
        Submit
      </button>
    </div>
  </form>
</body>

</html>
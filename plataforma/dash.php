<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen">

  <!-- Sidebar -->
  <aside id="sidebar" class="fixed md:relative top-0 left-0 h-full w-64 bg-white shadow-md transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
    <div class="p-4 border-b flex justify-between items-center md:justify-center">
      <h2 class="text-lg font-bold">Dashboard</h2>
      <button class="md:hidden text-xl" onclick="toggleSidebar()">✕</button>
    </div>
    <div class="p-4 space-y-3">
      <div class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center">👤</div>
        <div>
          <p class="font-medium">Johanna Doe</p>
          <p class="text-sm text-gray-500">johanna@company.com</p>
        </div>
      </div>
      <nav class="mt-6 space-y-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-100">🏠 Home</a>
        <a href="#" class="block p-2 rounded hover:bg-gray-100 bg-red-100 text-red-600">📊 Reports</a>
        <a href="#" class="block p-2 rounded hover:bg-gray-100">👥 Customers</a>
        <a href="#" class="block p-2 rounded hover:bg-gray-100">📌 Leads</a>
        <a href="#" class="block p-2 rounded hover:bg-gray-100">📦 Products</a>
        <a href="#" class="block p-2 rounded hover:bg-gray-100">⚙️ Settings</a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-hidden">
    <!-- Top Bar -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center md:hidden">
      <button onclick="toggleSidebar()" class="text-xl">☰</button>
      <h1 class="text-lg font-bold">Reports</h1>
      <div class="w-6"></div> <!-- Espaciador -->
    </header>

    <!-- Main -->
    <main class="flex-1 overflow-y-auto p-6">
      <h2 class="text-2xl font-semibold mb-4">Sales Performance</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-4 rounded-xl shadow">
          <h3 class="text-lg font-medium mb-2">Lead Optimizations</h3>
          <div class="h-32 bg-gray-100 rounded-md flex items-center justify-center text-gray-500">
            📊 Placeholder
          </div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow">
          <h3 class="text-lg font-medium mb-2">Bookings</h3>
          <ul class="text-sm text-gray-700 space-y-1">
            <li>💵 $1300.50</li>
            <li>💵 $720.25</li>
            <li>💵 $420.83</li>
          </ul>
        </div>
      </div>
    </main>
  </div>

  <!-- Script para abrir/cerrar sidebar -->
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById("sidebar");
      sidebar.classList.toggle("-translate-x-full");
    }
  </script>

</body>
</html>

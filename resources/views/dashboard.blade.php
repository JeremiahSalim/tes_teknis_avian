<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory Dashboard</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="max-w-6xl mx-auto p-4 bg-white shadow rounded mt-8">
    <h2 class="text-xl font-semibold mb-3">Filter Spare Parts</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <input type="text" id="searchInput" placeholder="Search part name or code"
        class="border rounded px-3 py-2 w-full focus:ring-2 focus:ring-blue-400">

      <select id="categoryFilter" class="border rounded px-3 py-2 w-full focus:ring-2 focus:ring-blue-400">
        <option value="all">All Categories</option>
          @foreach ($categories as $category)
          <option value="{{ $category }}">{{ $category }}</option>
          @endforeach
      </select>

      <select id="statusFilter" class="border rounded px-3 py-2 w-full focus:ring-2 focus:ring-blue-400">
        <option value="all">All Status</option>
        <option value="safe">Safe</option>
        <option value="critical">Critical</option>
      </select>
    </div>
</div>

    <div class="max-w-6xl mx-auto mt-6 bg-white shadow rounded overflow-hidden">
    <table class="w-full text-sm text-left border-collapse">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-3 border-b">Part Code</th>
          <th class="p-3 border-b">Part Name</th>
          <th class="p-3 border-b">Current Stock</th>
          <th class="p-3 border-b">Minimum Stock</th>
          <th class="p-3 border-b">Status</th>
        </tr>
      </thead>
      <tbody id="inventoryTable"></tbody>
    </table>

        <div id="loadingIndicator" class="text-center py-4 hidden">
      <div class="text-gray-500 animate-pulse">Loading data...</div>
    </div>

        <div id="emptyMessage" class="text-center py-4 text-gray-500 hidden">
      No spare parts found.
    </div>
  </div>

    <div class="text-center mt-6">
    <button id="openModalBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      Record Usage
    </button>
  </div>

  <div id="usageModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg relative">
      <h3 class="text-lg font-semibold mb-4">Record Spare Part Usage</h3>

      <form id="usageForm" class="space-y-3">
        <select id="machine_id" name="machine_id" class="border rounded w-full px-3 py-2" required>
          <option value="">Select Machine</option>
          @foreach ($machines as $machine)
          <option value="{{ $machine->id }}">{{ $machine->machine_name }}</option>
          @endforeach
          </select>

        <select id="spare_part_id" name="spare_part_id" class="border rounded w-full px-3 py-2" required>
          <option value="">Select Spare Part</option>
          @foreach ($spareParts as $part)
          <option value="{{ $part->id }}">{{ $part->part_name }}</option>
          @endforeach
        </select>

        <input type="number" id="quantity_used" name="quantity_used"
          class="border rounded w-full px-3 py-2" placeholder="Quantity Used" required min="1">

        <textarea id="notes" name="notes" rows="2" class="border rounded w-full px-3 py-2"
          placeholder="Notes..." required></textarea>

        <input type="text" id="recorded_by" name="recorded_by"
          class="border rounded w-full px-3 py-2" placeholder="Recorded By" required>

        <button type="submit" id="submitBtn"
          class="bg-blue-600 w-full text-white py-2 rounded hover:bg-blue-700 disabled:opacity-50">
          Submit
        </button>
      </form>

      <button id="closeModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">✕</button>
    </div>
  </div>

    <div id="toast" class="hidden fixed bottom-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow-lg"></div>

  <script>
    // Debounce Function
    function debounce(func, delay) {
      let timer;
      return function () {
        const context = this;
        const args = arguments;
        clearTimeout(timer);
        timer = setTimeout(() => func.apply(context, args), delay);
      };
    }

    // Fetch Data Tabel (AJAX GET)
    function fetchInventory() {
      $('#loadingIndicator').removeClass('hidden');
      $('#inventoryTable').empty();
      $('#emptyMessage').addClass('hidden');

      $.ajax({
        url: '/api/spare-parts',
        method: 'GET',
        data: {
          search: $('#searchInput').val(),
          category: $('#categoryFilter').val(),
          status: $('#statusFilter').val()
        },
        success: function (response) {
          $('#loadingIndicator').addClass('hidden');

          if (response.data.length === 0) {
            $('#emptyMessage').removeClass('hidden');
            return;
          }

          response.data.forEach(sp => {
            const statusClass = sp.current_stock <= sp.minimum_stock
              ? 'text-red-600 font-semibold'
              : 'text-green-600 font-semibold';
            const statusText = sp.current_stock <= sp.minimum_stock ? 'Critical' : 'Safe';

            $('#inventoryTable').append(`
              <tr class="hover:bg-gray-50">
                <td class="p-3 border-b">${sp.part_code}</td>
                <td class="p-3 border-b">${sp.part_name}</td>
                <td class="p-3 border-b">${sp.current_stock}</td>
                <td class="p-3 border-b">${sp.minimum_stock}</td>
                <td class="p-3 border-b ${statusClass}">${statusText}</td>
              </tr>
            `);
          });
        },
        error: function (xhr) {
            const errMsg = xhr.responseJSON?.message || 'Error loading data. Retrying...';
          $('#loadingIndicator').addClass('hidden');
          showToast(errMsg, 'red');
          setTimeout(fetchInventory, 3000); // retry setelah 3s
        }
      });
    }

    // Fetch data tabel
    fetchInventory();

    // Auto-refresh setiap 15 seconds
    setInterval(fetchInventory, 15000);

    $('#categoryFilter, #statusFilter').on('change', fetchInventory);
    $('#searchInput').on('input', debounce(fetchInventory, 500));

    // MODAL BEHAVIOR
    $('#openModalBtn').click(() => $('#usageModal').removeClass('hidden'));
    $('#closeModalBtn').click(() => $('#usageModal').addClass('hidden'));

    // AJAX SUBMIT FORM
    $('#usageForm').submit(function (e) {
      e.preventDefault();
      
      const quantity = parseInt($('#quantity_used').val());
      
      // numeric validation.
      if (isNaN(quantity) || quantity <= 0) {
        showToast('Quantity Used must be a number greater than 0.', 'red');
        return; 
      }

      const formData = {
        machine_id: $('#machine_id').val(),
        spare_part_id: $('#spare_part_id').val(),
        quantity_used: quantity,
        notes: $('#notes').val(),
        recorded_by: $('#recorded_by').val()
      };

      $('#submitBtn').prop('disabled', true).text('Submitting...');

      $.ajax({
        url: '/api/spare-parts/usage/record',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        success: function () {
          showToast('Usage recorded successfully!', 'green');
          $('#usageForm')[0].reset(); // Clear form
          $('#usageModal').addClass('hidden'); // Close modal
          fetchInventory(); // Refresh table
        },
        error: function (xhr) {
          const errMsg = xhr.responseJSON?.message || 'Failed to record usage. Check server logs.';
          showToast(errMsg, 'red');
        },
        complete: function () {
          $('#submitBtn').prop('disabled', false).text('Submit');
        }
      });
    });

    // TOAST FUNCTION
    function showToast(message, color = 'green') {
      $('#toast')
        .removeClass('hidden bg-green-600 bg-red-600')
        .addClass(`bg-${color}-600`)
        .text(message)
        .fadeIn(200)
        .delay(2500)
        .fadeOut(500);
    }
  </script>
</body>
</html>
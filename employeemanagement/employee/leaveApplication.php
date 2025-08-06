<div class="main-content">
    <div class="form-container mx-auto">
      <h3 class="mb-4 text-center">Leave Application</h3>

      <form id="leaveForm">
        <div class="mb-3">
          <label for="Date" class="form-label">Date</label>
          <input type="text" class="form-control" id="date" name="Date" required>
        </div>

        <div class="mb-3">
          <label for="reason" class="form-label">Reason for Leave</label>
          <textarea class="form-control" id="reason" name="reason" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Request</button>
      </form>

      <div id="result" class="mt-4"></div>
    </div>
  </div>
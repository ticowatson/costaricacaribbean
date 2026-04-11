<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="submit_booking.php" class="modal-content">
      <input type="hidden" name="tour_id" id="modalTourId">
      <input type="hidden"  name='price' id="modalPrice">
      <div class="modal-header">
        <h5 class="modal-title">Book: <span id="modalTourName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
        <div class="mb-2"><label class="form-label">WhatsApp</label><input type="text" name="whatsapp" class="form-control"></div>
        <div class="mb-2">
  <label class="form-label">Email</label>
  <input type="email" name="email" class="form-control" required>
</div>
        <div class="mb-2"><label class="form-label">Where are you staying?</label><input type="text" name="lodging" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Date</label><input type="text" name="date" id="date" class="form-control" placeholder="Select a date" required></div>
        <div class="mb-2"><label class="form-label">Time</label><select name="time" id="time" class="form-select" required></select></div>
        <div class="mb-2"><label class="form-label">Number of People</label><input type="number" name="num_people" id="num_people" class="form-control" value="1" min="1" onchange="updateTotal()" required></div>
        <div class="mb-2"><strong>Total: <span id="total_display">₡0.00</span></strong></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success">Submit Booking</button>
      </div>
    </form>
  </div>
</div>

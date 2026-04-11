<!-- Add Schedule Modal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="add_schedule.php" class="modal-content">
      <input type="hidden" name="tour_id" value="<?= $selected_tour_id ?>">
      <div class="modal-header">
        <h5 class="modal-title">Add Tour Schedule</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Day of Week</label>
          <select name="day_of_week" class="form-select" required>
            <option value="">-- Select Day --</option>
            <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day): ?>
              <option value="<?= $day ?>"><?= $day ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-2">
          <label>Time</label>
          <input type="time" name="time" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Minimum People</label>
          <input type="number" name="min_people" class="form-control" min="1" value="1" required>
        </div>
        <div class="mb-2">
          <label>Maximum People</label>
          <input type="number" name="max_people" class="form-control" min="1" value="6" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<form method="POST" action="<?= escape($formAction) ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?= escape(getCsrfToken()) ?>">

    <div class="row">

        <div class="col-md-6 mb-3">

            <label for="vehicle_id" class="form-label">
                Vehicle
            </label>

            <select class="form-select"
                    id="vehicle_id"
                    name="vehicle_id"
                    required>

                <option value="">Select a vehicle</option>

                <?php foreach ($vehicles as $vehicle): ?>

                    <option value="<?= (int) $vehicle['vehicle_id'] ?>"
                        <?= (string) $record['vehicle_id'] ===
                            (string) $vehicle['vehicle_id']
                            ? 'selected' : '' ?>>

                        <?= escape((string) $vehicle['year']) ?>
                        <?= escape($vehicle['make']) ?>
                        <?= escape($vehicle['model']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label for="category" class="form-label">
                Category
            </label>

            <select class="form-select"
                    id="category"
                    name="category"
                    required>

                <option value="">Select a category</option>

                <?php foreach (getMaintenanceCategories() as $category): ?>

                    <option value="<?= escape($category) ?>"
                        <?= $record['category'] === $category
                            ? 'selected' : '' ?>>

                        <?= escape($category) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-4 mb-3">

            <label for="service_date" class="form-label">
                Service Date
            </label>

            <input type="date"
                   class="form-control"
                   id="service_date"
                   name="service_date"
                   value="<?= escape($record['service_date']) ?>"
                   min="1886-01-01"
                   max="<?= date('Y-m-d') ?>"
                   required>

        </div>

        <div class="col-md-4 mb-3">

            <label for="mileage" class="form-label">
                Service Mileage
            </label>

            <div class="input-group">

                <input type="number"
                       class="form-control"
                       id="mileage"
                       name="mileage"
                       value="<?= escape((string) $record['mileage']) ?>"
                       min="0"
                       max="9999999"
                       step="1"
                       required>

                <span class="input-group-text">mi</span>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <label for="cost" class="form-label">
                Cost
            </label>

            <div class="input-group">

                <span class="input-group-text">$</span>

                <input type="number"
                       class="form-control"
                       id="cost"
                       name="cost"
                       value="<?= escape((string) $record['cost']) ?>"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required>

            </div>

        </div>

        <div class="col-12 mb-3">

            <label for="notes" class="form-label">
                Notes (Optional)
            </label>

            <textarea class="form-control"
                      id="notes"
                      name="notes"
                      rows="4"
                      maxlength="2000"
                      placeholder="Enter any additional service details..."><?= escape($record['notes'] ?? '') ?></textarea>

        </div>

    </div>

    <div class="d-flex flex-wrap gap-2 mt-3">

        <button type="submit" class="btn btn-primary">
            <?= escape($submitLabel) ?>
        </button>

        <a href="/maintenance/" class="btn btn-outline-secondary">
            Cancel
        </a>

    </div>

</form>
<form method="POST" action="<?= escape($formAction) ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?= escape(getCsrfToken()) ?>">

    <div class="row">

        <div class="col-md-6 mb-3">
            <label for="make" class="form-label">
                Make
            </label>

            <input type="text"
                   class="form-control"
                   id="make"
                   name="make"
                   value="<?= escape((string) $vehicle['make']) ?>"
                   maxlength="50"
                   placeholder="Ford"
                   required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="model" class="form-label">
                Model
            </label>

            <input type="text"
                   class="form-control"
                   id="model"
                   name="model"
                   value="<?= escape((string) $vehicle['model']) ?>"
                   maxlength="50"
                   placeholder="Explorer Sport Trac"
                   required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="year" class="form-label">
                Year
            </label>

            <input type="number"
                   class="form-control"
                   id="year"
                   name="year"
                   value="<?= escape((string) $vehicle['year']) ?>"
                   min="1886"
                   max="<?= (int) date('Y') + 1 ?>"
                   step="1"
                   placeholder="2006"
                   required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="mileage" class="form-label">
                Current Mileage
            </label>

            <div class="input-group">

                <input type="number"
                       class="form-control"
                       id="mileage"
                       name="mileage"
                       value="<?= escape((string) $vehicle['mileage']) ?>"
                       min="0"
                       max="9999999"
                       step="1"
                       required>

                <span class="input-group-text">mi</span>

            </div>
        </div>

    </div>

    <div class="d-flex flex-wrap gap-2 mt-3">

        <button type="submit" class="btn btn-primary">
            <?= escape($submitLabel) ?>
        </button>

        <a href="/vehicles/" class="btn btn-outline-secondary">
            Cancel
        </a>

    </div>

</form>
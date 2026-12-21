
<!-- FINDER INFORMATION -->
<section class="form-section">
    <div class="form-grid two-columns">

        <div class="form-group">
            <label>Finder Name</label>
            <input type="text" name="finder_name"
                   placeholder="Enter your name" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone_number"
                   placeholder="Enter phone number" required>
        </div>

    </div>
</section>

<!-- PLACE AND DATE FOUND -->
<section class="form-section">
    <h2 class="section-heading">Place and Date Found</h2>

    <div class="form-grid two-columns">

        <div class="form-group">
            <label>Place Found</label>
            <select name="place_found" required>
                <option value="">Select place</option>
                <option value="Library">Library</option>
                <option value="Cafeteria">Cafeteria</option>
                <option value="Classroom">Classroom</option>
                <option value="Laboratory">Laboratory</option>
                <option value="Student Dormitory">Student Dormitory</option>
                <option value="Administration Building">Administration Building</option>
                <option value="Playground">Playground</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Date Found</label>
            <input type="date" name="date_found" required>
        </div>

    </div>
</section>

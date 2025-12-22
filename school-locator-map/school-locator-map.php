<?php
include '../global-library/database.php';

$stmt = $conn->prepare("
    SELECT DISTINCT school_name
    FROM tbl_school_location
    WHERE is_deleted = 0
    ORDER BY school_name
");
$stmt->execute();
$schools = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="mt-5">
    <h3 align="center">School Locator</h3>

    <div style="text-align:center; margin-bottom:15px;" class="justify-content-center align-items-center d-flex">
        <select
            class="form-select"
            id="schoolSelect"
            style="width:320px; padding:8px;"
            onchange="filterSchool()"
        >
            <option value="">Select School</option>
            <?php foreach ($schools as $s): ?>
                <option value="<?= htmlspecialchars($s['school_name']) ?>">
                    <?= htmlspecialchars($s['school_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <iframe
        id="schoolMap"
        width="100%"
        height="500"
        style="border:0"
        loading="lazy"
        allowfullscreen
        src="https://www.google.com/maps?q=schools+in+Silay+City&output=embed">
    </iframe>

</section>


<script>
    function filterSchool() {
        const school = document.getElementById('schoolSelect').value;

        if (!school) return;

        document.getElementById('schoolMap').src =
            'https://www.google.com/maps?q=' +
            encodeURIComponent(school + ' Silay City') +
            '&output=embed';
    }
</script>

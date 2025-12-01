<?php $pageTitle = "Edit Profile"; include "header.php"; ?>
<h2>Edit Profile</h2>
<p class="lede">Update your details and committee assignment. Changes are not saved yet.</p>

<div class="card">
    <h3>Profile Photo</h3>
    <div style="width: 140px; height: 140px; border: 2px dashed var(--border); border-radius: 14px; display: grid; place-items: center; color: var(--muted); margin-bottom: 16px; background: #f9fafb;">
        Upload placeholder
    </div>
    <form action="#" method="post">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="Jordan Lee" placeholder="Enter your full name">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="jordan.lee@iudm.org" placeholder="name@example.com">

        <label for="committee">Committee</label>
        <select id="committee" name="committee">
            <option>Hospitality</option>
            <option>Morale</option>
            <option>Fundraising</option>
            <option>Merchandising</option>
            <option>Operations</option>
        </select>

        <button type="submit">Save Profile</button>
    </form>
</div>

<?php include "footer.php"; ?>

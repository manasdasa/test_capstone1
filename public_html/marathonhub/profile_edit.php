<?php $pageTitle = "Edit Profile"; include "header.php"; ?>

<div class="banner">
    <div class="profile-pic"></div>
    <div class="banner-details">
        <div class="banner-name">Jane Smith</div>
        <div class="banner-meta">
            <span>General Participant</span>
            <span>Marketing</span>
            <span>2025</span>
        </div>
        <button class="donate-btn">DONATE</button>
    </div>
</div>

<div class="progress-wrapper">
    <div class="progress-bar">
        <div class="progress-fill" style="width: 69%;"></div>
    </div>
</div>
<div class="progress-actions">
    <div class="value-btn">$1035 Raised</div>
    <div class="value-btn">Goal $1500</div>
</div>

<div class="tabs">
    <div class="tab active">My Story</div>
    <div class="tab">Donations</div>
</div>
<div class="tab-panels">
    <div class="tab-panel">
        <h3>Edit Profile</h3>
        <form action="#" method="post">
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <div>
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="Jane">
                </div>
                <div>
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="Smith">
                </div>
            </div>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="jane.smith@gmail.com">

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="(123)-456-7890">

            <label for="bio">Bio / My Story</label>
            <textarea id="bio" name="bio" rows="4" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 10px; background: #f9fafb;">I’m fundraising to support MarathonHub and highlight the impact we make together.</textarea>

            <label for="committee">Committee</label>
            <select id="committee" name="committee">
                <option selected>Marketing</option>
                <option>Hospitality</option>
                <option>Fundraising</option>
                <option>Merchandising</option>
                <option>Operations</option>
            </select>

            <label>Profile Picture</label>
            <div style="width: 180px; height: 180px; border: 2px dashed var(--border); border-radius: 14px; display: grid; place-items: center; color: var(--muted); margin: 6px 0 16px; background: #f9fafb;">
                Upload placeholder
            </div>

            <button type="submit" class="donate-btn">SAVE CHANGES</button>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>

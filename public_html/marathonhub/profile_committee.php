<?php $pageTitle = "Committee Profile"; include "header.php"; ?>
<h2>Committee Profile</h2>
<p class="lede">Overview of committee performance and roster.</p>

<div class="grid">
    <div class="card">
        <h3>Committee Overview</h3>
        <div class="list-item"><span>Committee</span><strong>Hospitality</strong></div>
        <div class="list-item"><span>Total Raised</span><strong>$12,450</strong></div>
        <div class="list-item"><span>Goal</span><span>$15,000</span></div>
        <div class="list-item"><span>Percent to Goal</span><span>83%</span></div>
        <p class="help-text">Steady weekly growth with high participation.</p>
    </div>
    <div class="card">
        <h3>Committee Overview Card</h3>
        <p>Hospitality keeps morale high and manages event experience. Current focus: finalizing shift coverage and donor thank-you follow-ups.</p>
    </div>
</div>

<div class="card">
    <h3>Members in Committee</h3>
    <table style="width: 100%; border-collapse: collapse; font-weight: 600;">
        <thead>
            <tr style="text-align: left; color: var(--muted); font-size: 0.95rem;">
                <th style="padding: 10px 0; border-bottom: 1px solid var(--border);">Name</th>
                <th style="padding: 10px 0; border-bottom: 1px solid var(--border);">Role</th>
                <th style="padding: 10px 0; border-bottom: 1px solid var(--border);">Raised</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">Jordan Lee</td>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">Member</td>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">$480</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">Emily Chen</td>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">Member</td>
                <td style="padding: 12px 0; border-bottom: 1px solid var(--border);">$640</td>
            </tr>
            <tr>
                <td style="padding: 12px 0;">Miguel Ruiz</td>
                <td style="padding: 12px 0;">Member</td>
                <td style="padding: 12px 0;">$260</td>
            </tr>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>

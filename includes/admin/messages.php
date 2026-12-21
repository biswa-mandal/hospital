<?php
if (!defined('ADMIN_PORTAL')) exit;
$unread = isset($_GET['unread']) ? 1 : 0;
$messages = query("SELECT * FROM contacts WHERE (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)
                   AND (? = 0 OR is_read = 0) ORDER BY created_at DESC, id DESC",
                   [$like, $like, $like, $like, $unread]);
?>
<div class="row">
    <?php searchForm('Sender, subject or message'); ?>
    <a href="?section=messages&amp;unread=1">Unread only</a>
</div>
<?php if (!$messages->num_rows) { ?><p>No messages found.</p><?php } ?>
<?php foreach ($messages as $message) { ?>
    <article class="panel">
        <div class="row">
            <h2><?= escape($message['subject']) ?></h2>
            <?php statusBadge($message['is_read'] ? 'Read' : 'Unread'); ?>
        </div>
        <b><?= escape($message['name']) ?></b> · <?= escape($message['email']) ?>
        <small><?= escape($message['created_at']) ?></small>
        <p class="message"><?= escape($message['message']) ?></p>
        <div class="toolbar">
            <?php if (!$message['is_read']) { ?>
                <form method="post">
                    <?php actionFields('read_message', $message['id']); ?>
                    <button>Mark as read</button>
                </form>
            <?php } ?>
            <form method="post" onsubmit="return confirm('Permanently delete this message?')">
                <?php actionFields('delete_message', $message['id']); ?>
                <button class="danger">Delete</button>
            </form>
        </div>
    </article>
<?php } ?>

<?php
/**
 * Media Group Grid Template
 * Renders multiple media items referenced in <mediagroup render="grid"> tags.
 */
$media_group = $this->getVar('media_group');
$width = $this->getVar('width') ?: '300';
$height = $this->getVar('height') ?: 'auto';
?>
<div class="ca-mediagroup-grid row" style="display: flex; flex-wrap: wrap; gap: 1.5rem; margin: 1.5rem 0;">
    <?php if (is_array($media_group) && sizeof($media_group)): ?>
        <?php foreach ($media_group as $item): ?>
            <div class="ca-mediagroup-item col-md-4 col-sm-6" style="flex: 1 1 calc(33.333% - 1.5rem); min-width: 260px; box-sizing: border-box; background: #fdfdfd; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div class="ca-media-container" style="text-align: center; margin-bottom: 8px;">
                    <?php if (isset($item['tags']['medium'])): ?>
                        <?php echo $item['tags']['medium']; ?>
                    <?php elseif (isset($item['tags']['preview'])): ?>
                        <?php echo $item['tags']['preview']; ?>
                    <?php elseif (isset($item['urls']['medium'])): ?>
                        <img src="<?php echo htmlspecialchars($item['urls']['medium']); ?>" alt="<?php echo htmlspecialchars($item['caption'] ?? ''); ?>" style="max-width: 100%; height: <?php echo htmlspecialchars($height); ?>; object-fit: cover; border-radius: 4px;" />
                    <?php else: ?>
                        <div style="background: #edf2f7; height: 160px; display: flex; align-items: center; justify-content: center; color: #718096; border-radius: 4px;">[No Media Preview]</div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($item['caption'])): ?>
                    <div class="ca-media-caption" style="font-size: 0.9rem; color: #4a5568; margin-top: 6px; line-height: 1.4;">
                        <?php echo $item['caption']; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($item['display'])): ?>
                    <div class="ca-media-display" style="font-size: 0.85rem; font-weight: 600; color: #2d3748; margin-top: 4px;">
                        <?php echo $item['display']; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted"><em>No media available for this media group.</em></p>
    <?php endif; ?>
</div>

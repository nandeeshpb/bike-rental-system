<?php
/**
 * RideX - Map Widget Component
 * Leaflet.js map for bike tracking
 */
$mapId = $mapId ?? 'trackingMap';
$mapHeight = $mapHeight ?? '400px';
$centerLat = $centerLat ?? 12.9716;
$centerLng = $centerLng ?? 77.5946;
$zoom = $zoom ?? 14;
$bikeMarkers = $bikeMarkers ?? [];
$showRoute = $showRoute ?? false;
$trackingUrl = $trackingUrl ?? '';
?>
<div class="map-widget" style="height: <?php echo $mapHeight; ?>; border-radius: 16px; overflow: hidden; border: 1px solid var(--border-color);">
    <div id="<?php echo $mapId; ?>" style="width: 100%; height: 100%;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('<?php echo $mapId; ?>').setView([<?php echo $centerLat; ?>, <?php echo $centerLng; ?>], <?php echo $zoom; ?>);
    
    // Dark/light tile layer
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const tileUrl = isDark 
        ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
        : 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png';
    
    L.tileLayer(tileUrl, {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
        maxZoom: 19
    }).addTo(map);
    
    // Custom marker icon
    const bikeIcon = L.divIcon({
        className: 'map-marker',
        html: '<div class="marker-pin">&#128690;</div>',
        iconSize: [40, 40],
        iconAnchor: [20, 40]
    });
    
    // Add markers
    <?php if (!empty($bikeMarkers)): ?>
    const markers = <?php echo json_encode($bikeMarkers); ?>;
    markers.forEach(function(m) {
        const marker = L.marker([m.lat, m.lng], {icon: bikeIcon}).addTo(map);
        marker.bindPopup('<b>' + (m.name || 'Bike') + '</b><br>' + (m.status || 'Available'));
    });
    <?php endif; ?>
    
    <?php if ($showRoute && !empty($trackingUrl)): ?>
    // Live tracking
    let trackingMarker = null;
    let routeLine = null;
    const pickupPoint = [<?php echo $centerLat; ?>, <?php echo $centerLng; ?>];
    
    function updateTracking() {
        fetch('<?php echo $trackingUrl; ?>')
            .then(r => r.json())
            .then(data => {
                if (data.success && data.location) {
                    const pos = [data.location.latitude, data.location.longitude];
                    if (trackingMarker) {
                        trackingMarker.setLatLng(pos);
                    } else {
                        trackingMarker = L.marker(pos, {icon: bikeIcon}).addTo(map);
                        trackingMarker.bindPopup('<b><?php echo e($bikeName ?? "Bike"); ?></b><br>Live Location');
                    }
                    if (!routeLine) {
                        routeLine = L.polyline([pickupPoint, pos], {
                            color: '#6C63FF',
                            weight: 3,
                            dashArray: '10, 10'
                        }).addTo(map);
                    } else {
                        routeLine.setLatLngs([pickupPoint, pos]);
                    }
                    map.fitBounds([pickupPoint, pos], {padding: [50, 50]});
                }
            })
            .catch(err => console.log('Tracking update failed'));
    }
    
    updateTracking();
    setInterval(updateTracking, 5000);
    <?php endif; ?>
});
</script>

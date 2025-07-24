/**
 * Initializes the user map.
 *
 * @param {string} mapId - The ID of the HTML element to render the map in.
 * @param {string} countryCountsUrl - The URL to fetch country counts.
 * @param {string} geoJsonUrl - The URL to fetch GeoJSON data.
 */

/* global L */

define([], function() {
    return {
        init: function(mapId, countryCountsUrl, geoJsonUrl) {
            const map = L.map(mapId).setView([20, 0], 2);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 6,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            Promise.all([
                fetch(geoJsonUrl.toString()).then(res => res.json()),
                fetch(countryCountsUrl.toString()).then(res => res.json())
            ]).then(([geojson, countryCounts]) => {
                /**
                 * Gets color for number of people
                 * @param {int} d - number of people
                 * @returns color
                 * */
                function getColor(d) {
                    return d > 50 ? '#08519c' :
                        d > 20 ? '#3182bd' :
                            d > 10 ? '#6baed6' :
                                d > 5  ? '#9ecae1' :
                                    d > 0  ? '#c6dbef' :
                                        '#f0f0f0';
                }

                /**
                 * style for countries
                 * @param {object} feature
                 * @returns {{fillColor: (string), weight: number, opacity: number, color: string, fillOpacity: number}}
                 */
                function style(feature) {
                    const code = feature.id;
                    const value = countryCounts[code] || 0;
                    return {
                        fillColor: getColor(value),
                        weight: 1,
                        opacity: 1,
                        color: 'white',
                        fillOpacity: 0.7
                    };
                }

                L.geoJson(geojson, {
                    style: style,
                    onEachFeature: function(feature, layer) {
                        const code = feature.id;
                        const count = countryCounts[code] || 0;
                        layer.bindPopup(`${feature.properties.name}: ${count} users`);
                    }
                }).addTo(map);
            });
        }
    };
});

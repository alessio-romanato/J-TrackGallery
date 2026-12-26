// ************************************************
// Animated cursor on track
// Design and javascript Code inspired from http://www.utagawavtt.com/
// @copyright (C) 2026 Alessio Romanato - Modifications to original component

function hover_profil_graph(animatedCursorLayer, animatedCursorIcon, allpoints, originalIdx, autocenter)
{
	// enable moving cursor
	animatedCursorLayer.setVisible(true); // for opera broken in Firefox
	//animatedCursorIcon.opacity = 0.7; // for Firefox
        
	animatedCursorIcon.setCoordinates(ol.proj.fromLonLat(allpoints[originalIdx], jtgView.getProjection()));
	//animatedCursorIcon.redraw();

	// ************************************************
	// highlight the track depending on the position
	// create the gpxHover feature if it doesn't exist yet
	animatedCursorLayer.getSource().getFeatureById('cursorTrack').getGeometry().setCoordinates(allpoints.slice(0,originalIdx));
	animatedCursorLayer.getSource().getFeatureById('cursorTrack').getGeometry().transform('EPSG:4326',jtgView.getProjection()); // TODO: transform points before storing them?
	// ************************************************

	// if the point is out of the map, center on it
        /*
	if (autocenter) {
		if (animatedCursorIcon.markers.length > 0 && !animatedCursorIcon.markers[0].onScreen()) {
		olmap.setCenter(lonlat);
		}
	}
        */

}

function out_profil_graph(animatedCursorLayer)
{
	animatedCursorLayer.setVisible(false);  // for opera broken in Firefox

}

// Sync map and elevation graph: hovering the map moves the cursor on the
// graph (and shows the track cursor on the map), like chart hover does.
// Chart points can be subsampled (maxTrkptDisplay), so chart and track points
// are matched through the cumulative distances of the track points.
function nearestDistIndex(values, dist)
{
	var lo = 0;
	var hi = values.length - 1;
	if (dist <= values[0]) return 0;
	if (dist >= values[hi]) return hi;
	while (hi - lo > 1) {
		var mid = (lo + hi) >> 1;
		if (values[mid] <= dist) {
			lo = mid;
		}
		else {
			hi = mid;
		}
	}
	return ((dist - values[lo]) <= (values[hi] - dist)) ? lo : hi;
}

function jtgHoverChartPoint(point)
{
	if (!jtgGraphSync) {
		return;
	}
	var idx = jtgGraphSync.chartToMap[point.index];
	if (typeof idx !== 'undefined') {
		hover_profil_graph(animatedCursorLayer, animatedCursorIcon, allpoints, idx, false);
	}
}

function initChartMapSync()
{
	if (typeof jtgMap === 'undefined' || !jtgMap
		|| typeof jtgView === 'undefined' || !jtgView
		|| typeof jtgChart === 'undefined' || !jtgChart || !jtgChart.series.length
		|| typeof allpoints === 'undefined' || typeof allpointDistances === 'undefined'
		|| allpointDistances.length < 2)
	{
		return;
	}

	var chart = jtgChart;
	var pts = chart.series[0].points;
	if (!pts.length) {
		return;
	}

	// chart point distances in meters: chart x is scaled so it matches the
	// total track length from allpointDistances
	var factor = allpointDistances[allpointDistances.length - 1] / pts[pts.length - 1].x;
	var chartDist = [];
	for (var i = 0; i < pts.length; i++) {
		chartDist.push(pts[i].x * factor);
	}

	var chartToMap = chartDist.map(function (d) {
		return nearestDistIndex(allpointDistances, d);
	});
	var lastChartIdx = -1;
	jtgGraphSync = { chartToMap: chartToMap };

	var mapPoints = allpoints.map(function (p) {
		return ol.proj.fromLonLat(p, jtgView.getProjection());
	});
	var lastPointIdx = -1;

	var showChartAt = function (chartIdx) {
		if (lastChartIdx >= 0 && lastChartIdx !== chartIdx
			&& chart.series[0].points[lastChartIdx]) {
			chart.series[0].points[lastChartIdx].setState('');
		}
		var p = chart.series[0].points[chartIdx];
		if (p) {
			p.setState('hover');
			chart.tooltip.refresh([p]);
		}
		lastChartIdx = chartIdx;
	};

	var showAt = function (idx) {
		if (idx === lastPointIdx) {
			return;
		}
		hover_profil_graph(animatedCursorLayer, animatedCursorIcon, allpoints, idx, false);
		showChartAt(nearestDistIndex(chartDist, allpointDistances[idx]));
		lastPointIdx = idx;
	};

	var hideAll = function () {
		out_profil_graph(animatedCursorLayer);
		if (lastPointIdx >= 0) {
			lastPointIdx = -1;
		}
		if (lastChartIdx >= 0) {
			if (chart.series[0].points[lastChartIdx]) {
				chart.series[0].points[lastChartIdx].setState('');
			}
			lastChartIdx = -1;
		}
		chart.tooltip.hide();
	};

	var move = function (evt) {
		var thr2 = Math.pow(jtgView.getResolution() * 25, 2);
		var best = -1;
		var bestD = Infinity;
		for (var i = 0; i < mapPoints.length; i++) {
			var dx = mapPoints[i][0] - evt.coordinate[0];
			var dy = mapPoints[i][1] - evt.coordinate[1];
			var d = dx * dx + dy * dy;
			if (d < bestD) {
				bestD = d;
				best = i;
			}
		}
		if (best >= 0 && bestD <= thr2) {
			showAt(best);
		}
		else if (lastPointIdx >= 0) {
			hideAll();
		}
	};

	// pointermove covers desktop hover and touch drag; pointerdown covers
	// touch taps (no move event on a stationary tap)
	jtgMap.on('pointermove', move);
	jtgMap.on('pointerdown', move);
	jtgMap.getViewport().addEventListener('mouseleave', hideAll);
}

var animated_cursor_style = function( feature ) {
  
      var style = {
        'Point': new ol.style.Style({
          image: new ol.style.Icon({
              src: jtgBaseUrl + 'components/com_jtg/assets/images/orange-dot.png',
              anchorOrigin: 'bottom-left',
              anchor: [0.5,0]
          })
        }),
        'LineString': new ol.style.Style({
          stroke: new ol.style.Stroke({
            color: '#f00',
            width: 2
          })
        }),
        'MultiLineString': new ol.style.Style({
          stroke: new ol.style.Stroke({
            color: '#0f0',
            width: 2
          })
        })
      };

    return style[feature.getGeometry().getType()];
}

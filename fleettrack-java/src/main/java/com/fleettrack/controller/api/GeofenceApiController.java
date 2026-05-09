package com.fleettrack.controller.api;

import com.fleettrack.model.Geofence;
import com.fleettrack.repository.GeofenceRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.List;

@RestController
@RequestMapping("/api/geofences")
@RequiredArgsConstructor
public class GeofenceApiController {

    private final GeofenceRepository geofenceRepository;

    @GetMapping
    public ResponseEntity<List<Geofence>> getGeofences() {
        return ResponseEntity.ok(geofenceRepository.findAll());
    }
}

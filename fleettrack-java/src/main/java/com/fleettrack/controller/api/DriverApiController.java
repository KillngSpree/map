package com.fleettrack.controller.api;

import com.fleettrack.model.Driver;
import com.fleettrack.model.Trip;
import com.fleettrack.service.DriverService;
import com.fleettrack.service.TripService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/drivers")
@RequiredArgsConstructor
public class DriverApiController {

    private final DriverService driverService;
    private final TripService tripService;

    @GetMapping
    public ResponseEntity<List<Driver>> getDrivers() {
        return ResponseEntity.ok(driverService.getAllDrivers());
    }

    @GetMapping("/{id}/trips")
    public ResponseEntity<List<Trip>> getDriverTrips(@PathVariable Long id) {
        return ResponseEntity.ok(tripService.getTripsByDriver(id));
    }
}

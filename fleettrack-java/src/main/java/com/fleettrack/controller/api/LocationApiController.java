package com.fleettrack.controller.api;

import com.fleettrack.dto.LocationMessage;
import com.fleettrack.model.Driver;
import com.fleettrack.model.Location;
import com.fleettrack.model.User;
import com.fleettrack.model.enums.DriverStatus;
import com.fleettrack.service.DriverService;
import com.fleettrack.service.LocationService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.security.core.annotation.AuthenticationPrincipal;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api")
@RequiredArgsConstructor
public class LocationApiController {

    private final LocationService locationService;
    private final DriverService driverService;

    @PostMapping("/locations")
    public ResponseEntity<Location> storeLocation(
            @AuthenticationPrincipal User user,
            @RequestBody LocationMessage msg) {
            
        Driver driver = driverService.getDriverByUser(user)
                .orElseThrow(() -> new IllegalArgumentException("Driver not found"));
                
        Location loc = locationService.saveLocation(
                driver.getId(), null, msg.getLatitude(), msg.getLongitude(), msg.getSpeed(), msg.getHeading());
                
        return ResponseEntity.ok(loc);
    }

    @PostMapping("/driver/status")
    public ResponseEntity<Void> setStatus(
            @AuthenticationPrincipal User user,
            @RequestParam String status) {
            
        Driver driver = driverService.getDriverByUser(user)
                .orElseThrow(() -> new IllegalArgumentException("Driver not found"));
                
        driverService.toggleStatus(driver.getId(), DriverStatus.valueOf(status.toUpperCase()));
        return ResponseEntity.ok().build();
    }

    @PostMapping("/sos")
    public ResponseEntity<Void> sos(@AuthenticationPrincipal User user) {
        Driver driver = driverService.getDriverByUser(user)
                .orElseThrow(() -> new IllegalArgumentException("Driver not found"));
                
        driverService.setSosActive(driver.getId(), true);
        return ResponseEntity.ok().build();
    }

    @PostMapping("/sos/cancel")
    public ResponseEntity<Void> cancelSos(@AuthenticationPrincipal User user) {
        Driver driver = driverService.getDriverByUser(user)
                .orElseThrow(() -> new IllegalArgumentException("Driver not found"));
                
        driverService.setSosActive(driver.getId(), false);
        return ResponseEntity.ok().build();
    }
}

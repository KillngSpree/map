package com.fleettrack.service;

import com.fleettrack.dto.LocationMessage;
import com.fleettrack.model.Driver;
import com.fleettrack.model.Location;
import com.fleettrack.model.Trip;
import com.fleettrack.repository.DriverRepository;
import com.fleettrack.repository.LocationRepository;
import com.fleettrack.repository.TripRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.messaging.simp.SimpMessagingTemplate;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDateTime;

@Service
@RequiredArgsConstructor
public class LocationService {

    private final LocationRepository locationRepository;
    private final DriverRepository driverRepository;
    private final TripRepository tripRepository;
    private final SimpMessagingTemplate messagingTemplate;

    @Transactional
    public Location saveLocation(Long driverId, Long tripId, Double lat, Double lng, Float speed, Float heading) {
        Driver driver = driverRepository.findById(driverId)
                .orElseThrow(() -> new IllegalArgumentException("Driver not found"));
        
        Trip trip = null;
        if (tripId != null) {
            trip = tripRepository.findById(tripId).orElse(null);
        }

        Location location = new Location();
        location.setDriver(driver);
        location.setTrip(trip);
        location.setLatitude(lat);
        location.setLongitude(lng);
        location.setSpeed(speed);
        location.setHeading(heading);
        location.setRecordedAt(LocalDateTime.now());
        
        // Update driver's current position
        driver.setCurrentLatitude(lat);
        driver.setCurrentLongitude(lng);
        driver.setCurrentSpeed(speed);
        driver.setCurrentHeading(heading);
        driver.setLastSeenAt(LocalDateTime.now());
        driverRepository.save(driver);

        Location savedLocation = locationRepository.save(location);

        // Broadcast to WebSocket
        LocationMessage msg = new LocationMessage(driverId, lat, lng, speed, heading);
        messagingTemplate.convertAndSend("/topic/locations", msg);
        messagingTemplate.convertAndSend("/topic/locations/" + driverId, msg);

        return savedLocation;
    }
}

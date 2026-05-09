package com.fleettrack.service;

import com.fleettrack.model.Driver;
import com.fleettrack.model.Trip;
import com.fleettrack.model.enums.TripStatus;
import com.fleettrack.repository.TripRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDateTime;
import java.util.List;
import java.util.UUID;

@Service
@RequiredArgsConstructor
public class TripService {

    private final TripRepository tripRepository;

    public List<Trip> getTripsByDriver(Long driverId) {
        return tripRepository.findByDriverIdOrderByStartedAtDesc(driverId);
    }

    @Transactional
    public Trip startTrip(Driver driver, String startAddress) {
        Trip trip = new Trip();
        trip.setDriver(driver);
        trip.setTripCode("TRP-" + UUID.randomUUID().toString().substring(0, 8).toUpperCase());
        trip.setStatus(TripStatus.ACTIVE);
        trip.setStartedAt(LocalDateTime.now());
        trip.setStartAddress(startAddress);
        return tripRepository.save(trip);
    }

    @Transactional
    public Trip endTrip(Long tripId, String endAddress, Float totalDistance) {
        return tripRepository.findById(tripId).map(trip -> {
            trip.setStatus(TripStatus.COMPLETED);
            trip.setEndedAt(LocalDateTime.now());
            trip.setEndAddress(endAddress);
            trip.setTotalDistance(totalDistance);
            return tripRepository.save(trip);
        }).orElseThrow(() -> new IllegalArgumentException("Trip not found"));
    }
}

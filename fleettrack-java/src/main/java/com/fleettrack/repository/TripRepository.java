package com.fleettrack.repository;

import com.fleettrack.model.Trip;
import com.fleettrack.model.Driver;
import com.fleettrack.model.enums.TripStatus;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface TripRepository extends JpaRepository<Trip, Long> {
    List<Trip> findByDriverIdOrderByStartedAtDesc(Long driverId);
    List<Trip> findByDriverAndStatus(Driver driver, TripStatus status);
    Optional<Trip> findByTripCode(String tripCode);
    long countByStatus(TripStatus status);
}

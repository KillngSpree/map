package com.fleettrack.repository;

import com.fleettrack.model.Location;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.time.LocalDateTime;
import java.util.List;
import java.util.Optional;

@Repository
public interface LocationRepository extends JpaRepository<Location, Long> {
    List<Location> findByDriverIdAndRecordedAtBetweenOrderByRecordedAtAsc(Long driverId, LocalDateTime start, LocalDateTime end);
    List<Location> findByTripIdOrderByRecordedAtAsc(Long tripId);
    Optional<Location> findTopByDriverIdOrderByRecordedAtDesc(Long driverId);
}

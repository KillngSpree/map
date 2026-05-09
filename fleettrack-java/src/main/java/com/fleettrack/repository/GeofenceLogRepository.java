package com.fleettrack.repository;

import com.fleettrack.model.GeofenceLog;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.util.List;

@Repository
public interface GeofenceLogRepository extends JpaRepository<GeofenceLog, Long> {
    List<GeofenceLog> findByGeofenceIdOrderByRecordedAtDesc(Long geofenceId);
    List<GeofenceLog> findTop50ByOrderByRecordedAtDesc();
}

package com.fleettrack.repository;

import com.fleettrack.model.Driver;
import com.fleettrack.model.User;
import com.fleettrack.model.enums.DriverStatus;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface DriverRepository extends JpaRepository<Driver, Long> {
    Optional<Driver> findByUser(User user);
    List<Driver> findByStatus(DriverStatus status);
    List<Driver> findBySosActiveTrue();
    long countByStatus(DriverStatus status);
}

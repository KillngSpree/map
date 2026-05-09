package com.fleettrack.service;

import com.fleettrack.model.Driver;
import com.fleettrack.model.User;
import com.fleettrack.model.enums.DriverStatus;
import com.fleettrack.repository.DriverRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDateTime;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class DriverService {

    private final DriverRepository driverRepository;

    public List<Driver> getAllDrivers() {
        return driverRepository.findAll();
    }

    public Optional<Driver> getDriverById(Long id) {
        return driverRepository.findById(id);
    }

    public Optional<Driver> getDriverByUser(User user) {
        return driverRepository.findByUser(user);
    }

    @Transactional
    public Driver saveDriver(Driver driver) {
        return driverRepository.save(driver);
    }

    @Transactional
    public void toggleStatus(Long driverId, DriverStatus status) {
        driverRepository.findById(driverId).ifPresent(driver -> {
            driver.setStatus(status);
            if (status == DriverStatus.ONLINE || status == DriverStatus.MOVING) {
                driver.setLastSeenAt(LocalDateTime.now());
            }
            driverRepository.save(driver);
        });
    }

    @Transactional
    public void setSosActive(Long driverId, boolean isActive) {
        driverRepository.findById(driverId).ifPresent(driver -> {
            driver.setSosActive(isActive);
            driverRepository.save(driver);
        });
    }
}

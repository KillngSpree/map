package com.fleettrack.model;

import com.fleettrack.model.enums.Role;
import com.fleettrack.model.enums.DriverStatus;
import com.fleettrack.repository.UserRepository;
import com.fleettrack.repository.DriverRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.boot.CommandLineRunner;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Component;

import java.time.LocalDateTime;

@Component
@RequiredArgsConstructor
public class DatabaseSeeder implements CommandLineRunner {

    private final UserRepository userRepository;
    private final DriverRepository driverRepository;
    private final PasswordEncoder passwordEncoder;

    @Override
    public void run(String... args) {
        if (userRepository.count() == 0) {
            User admin = new User();
            admin.setName("Admin User");
            admin.setEmail("admin@driver-tracking.test");
            admin.setPassword(passwordEncoder.encode("admin123"));
            admin.setRole(Role.ADMIN);
            admin.setCreatedAt(LocalDateTime.now());
            userRepository.save(admin);

            User driverUser = new User();
            driverUser.setName("Juan Driver");
            driverUser.setEmail("juan@driver-tracking.test");
            driverUser.setPassword(passwordEncoder.encode("driver123"));
            driverUser.setRole(Role.DRIVER);
            driverUser.setCreatedAt(LocalDateTime.now());
            userRepository.save(driverUser);

            Driver driver = new Driver();
            driver.setUser(driverUser);
            driver.setEmployeeId("DRV-001");
            driver.setStatus(DriverStatus.OFFLINE);
            driver.setCreatedAt(LocalDateTime.now());
            driverRepository.save(driver);
        }
    }
}

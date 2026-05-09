package com.fleettrack.model;

import com.fleettrack.model.enums.DriverStatus;
import jakarta.persistence.*;
import lombok.Getter;
import lombok.Setter;
import org.springframework.data.annotation.CreatedDate;
import org.springframework.data.jpa.domain.support.AuditingEntityListener;

import java.time.LocalDateTime;

@Entity
@Table(name = "drivers")
@Getter
@Setter
@EntityListeners(AuditingEntityListener.class)
public class Driver {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;

    @OneToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "user_id", nullable = false)
    private User user;

    @Column(name = "employee_id", unique = true)
    private String employeeId;

    @Column(length = 20)
    private String phone;

    @Column(name = "license_number")
    private String licenseNumber;

    @Column(name = "license_expiry")
    private java.time.LocalDate licenseExpiry;

    @Column(name = "vehicle_plate", length = 20)
    private String vehiclePlate;

    @Column(name = "vehicle_type")
    private String vehicleType = "sedan"; // sedan, van, truck, motorcycle

    @Column(name = "vehicle_color")
    private String vehicleColor;

    @Column(name = "vehicle_model")
    private String vehicleModel;

    @Enumerated(EnumType.STRING)
    @Column(nullable = false)
    private DriverStatus status = DriverStatus.OFFLINE;

    @Column(name = "current_latitude")
    private Double currentLatitude;

    @Column(name = "current_longitude")
    private Double currentLongitude;

    @Column(name = "current_speed")
    private Float currentSpeed = 0f; // km/h

    @Column(name = "current_heading")
    private Float currentHeading = 0f; // degrees

    @Column(name = "last_seen_at")
    private LocalDateTime lastSeenAt;

    @Column(name = "sos_active", nullable = false)
    private boolean sosActive = false;

    @Column(length = 65535)
    private String notes;

    @CreatedDate
    @Column(name = "created_at", updatable = false)
    private LocalDateTime createdAt;

    @Column(name = "deleted_at")
    private LocalDateTime deletedAt;
}

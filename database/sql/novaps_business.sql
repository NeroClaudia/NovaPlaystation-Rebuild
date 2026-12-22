CREATE TABLE user_identities (
    user_id BIGINT PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    identity_doc_type VARCHAR(20) CHECK (identity_doc_type IN ('Kartu Pelajar', 'KTP', 'SIM', 'KTM')),
    identity_doc_url VARCHAR(255),
    identity_status VARCHAR(20) NOT NULL DEFAULT 'Missing',
    identity_reject_reason VARCHAR(255),
    identity_verified_at TIMESTAMPTZ,
    identity_verified_by BIGINT REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT chk_identity_status CHECK (
        identity_status IN (
            'Missing',
            'Pending',
            'Verified',
            'Rejected'
        )
    ),
    CONSTRAINT chk_identity_reject_reason CHECK (
        (
            identity_status = 'Rejected'
                AND identity_reject_reason IS NOT NULL
                AND TRIM(identity_reject_reason) <> ''
        )
        OR
        (
            identity_status <> 'Rejected'
                AND identity_reject_reason IS NULL
        )
    )
);

-- Dari device • category
CREATE TABLE device_categories (
    category VARCHAR(20) PRIMARY KEY CHECK (btrim(category) <> '')
);
INSERT INTO device_categories(category) VALUES ('PS3'), ('PS4');

-- Dari device • device_id, device_name, serial_number, price_per_day, status
CREATE TABLE devices (
    device_id SERIAL PRIMARY KEY,
    device_name VARCHAR(50) NOT NULL,
    serial_number VARCHAR(50) NOT NULL UNIQUE,
    price_per_day NUMERIC(10, 2) NOT NULL CHECK (price_per_day > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'Available'
        CHECK (status IN ('Available', 'Maintenance')),
    category VARCHAR(20) NOT NULL REFERENCES device_categories(category)
);

-- Dari booking • booking_id, booking_code, customer_id, staff_id, fulfillment_status, scheduled_at, completed_at, created_at, cancel_reason, cancelled_at, additional_notes
CREATE TABLE bookings (
    booking_id SERIAL PRIMARY KEY,
    booking_code VARCHAR(8) NOT NULL UNIQUE
        DEFAULT UPPER(SUBSTR(MD5(RANDOM()::text || CLOCK_TIMESTAMP()::text), 1, 8)),
    customer_id BIGINT NOT NULL REFERENCES users(id),
    staff_id BIGINT REFERENCES users(id),
    fulfillment_status VARCHAR(20) NOT NULL DEFAULT 'Pending'
        CHECK (fulfillment_status IN (
        'Pending',
        'Confirmed',
        'Shipped',
        'Complete',
        'Cancelled'
        )
        ),
    scheduled_at TIMESTAMPTZ,
    completed_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    cancel_reason VARCHAR(255),
    cancelled_at TIMESTAMPTZ,
    additional_notes VARCHAR(300)
);

-- Dari booking • shipped_at, shipping_cost, address_snapshot, delivery_latitude, delivery_longitude, delivery_distance_meters, delivery_duration_seconds
CREATE TABLE deliveries (
    booking_id INT PRIMARY KEY REFERENCES bookings(booking_id) ON DELETE CASCADE,
    shipped_at TIMESTAMPTZ,
    shipping_cost INTEGER NOT NULL DEFAULT 0,
    address_snapshot TEXT NOT NULL,
    delivery_latitude NUMERIC(10, 7),
    delivery_longitude NUMERIC(10, 7),
    delivery_distance_meters INTEGER,
    delivery_duration_seconds INTEGER,
    CONSTRAINT chk_delivery_distance
        CHECK (delivery_distance_meters >= 0),
    CONSTRAINT chk_delivery_duration
        CHECK (delivery_duration_seconds >= 0),
    CONSTRAINT chk_shipping_cost
        CHECK (shipping_cost >= 0),
    CONSTRAINT chk_delivery_route_consistency
        CHECK (
            (delivery_distance_meters IS NULL) =
            (delivery_duration_seconds IS NULL)
        )
);

-- Dari payment • payment_id, booking_id, payment_method, payment_status, payment_expires_at, payment_proof_url, payment_verified_at, paid_at
CREATE TABLE payments (
    payment_id SERIAL PRIMARY KEY,
    booking_id INT NOT NULL UNIQUE REFERENCES bookings(booking_id) ON DELETE CASCADE,
    payment_method VARCHAR(20) NOT NULL CHECK (payment_method IN ('QRIS', 'Cash')),
    payment_status VARCHAR(30) NOT NULL DEFAULT 'Pending' CHECK (payment_status IN (
        'Pending',
        'AwaitingVerification',
        'Paid',
        'Expired',
        'Rejected',
        'Cancelled'
        )),
    payment_expires_at TIMESTAMPTZ,
    payment_proof_url VARCHAR(255),
    payment_verified_at TIMESTAMPTZ,
    paid_at TIMESTAMPTZ,
    CONSTRAINT chk_payment_consistency CHECK ((payment_status = 'Paid') = (payment_verified_at IS NOT NULL)),
    refund_eligible BOOLEAN GENERATED ALWAYS AS
        (payment_method = 'QRIS' AND payment_status IN ('Rejected','Expired','Cancelled')) STORED,
    UNIQUE (payment_id, refund_eligible)
);

-- Dari payment • refund_status, refund_amount, refund_received_at, refunded_at, refunded_by, refund_note
CREATE TABLE refunds (
    payment_id INT PRIMARY KEY REFERENCES payments(payment_id) ON DELETE CASCADE,
    refund_status VARCHAR(20) NOT NULL DEFAULT 'NotRequired',
    refund_amount NUMERIC(12, 2),
    refund_received_at TIMESTAMPTZ,
    refunded_at TIMESTAMPTZ,
    refunded_by BIGINT REFERENCES users(id) ON DELETE SET NULL,
    refund_note VARCHAR(255),
    CONSTRAINT chk_refund_status
    CHECK (
        refund_status IN (
            'NotRequired',
            'UnderReview',
            'Pending',
            'Refunded'
        )
    ),
    CONSTRAINT chk_refund_consistency
    CHECK (
        (
            refund_status IN ('NotRequired', 'UnderReview')
                AND refund_amount IS NULL
                AND refund_received_at IS NULL
                AND refunded_at IS NULL
                AND refunded_by IS NULL
        )
        OR
        (
            refund_status = 'Pending'
                AND refund_amount IS NOT NULL
                AND refund_amount > 0
                AND refund_received_at IS NOT NULL
                AND refunded_at IS NULL
                AND refunded_by IS NULL
        )
        OR
        (
            refund_status = 'Refunded'
                AND refund_amount IS NOT NULL
                AND refund_amount > 0
                AND refund_received_at IS NOT NULL
                AND refunded_at IS NOT NULL
                AND refunded_at >= refund_received_at
        )
    ),
    requires_eligibility BOOLEAN GENERATED ALWAYS AS
        (CASE WHEN refund_status <> 'NotRequired' THEN TRUE ELSE NULL END) STORED,
    FOREIGN KEY (payment_id, requires_eligibility)
        REFERENCES payments(payment_id, refund_eligible) DEFERRABLE INITIALLY DEFERRED
);

-- Dari rental • rental_id, booking_id, device_id, start_time, duration_hours, price_per_day, rental_status, rented_at, overdue_at, returned_at, condition_at_return
CREATE TABLE rentals (
    rental_id SERIAL PRIMARY KEY,
    booking_id INT NOT NULL REFERENCES bookings (booking_id) ON DELETE CASCADE,
    device_id INT NOT NULL REFERENCES devices (device_id),
    start_time TIMESTAMPTZ NOT NULL,
    duration_hours INT NOT NULL CHECK (duration_hours >= 24 AND MOD(duration_hours, 24) = 0),
    price_per_day NUMERIC(10, 2) NOT NULL CHECK (price_per_day > 0),
    rental_status VARCHAR(20) NOT NULL DEFAULT 'Booked'
        CHECK (rental_status IN (
        'Booked',
        'Rented',
        'Overdue',
        'Returned',
        'Cancelled')
        ),
    rented_at TIMESTAMPTZ,
    overdue_at TIMESTAMPTZ,
    returned_at TIMESTAMPTZ,
    condition_at_return VARCHAR(100),
    CONSTRAINT uq_booking_device UNIQUE (booking_id, device_id)
);

-- Dari rental • late_fee_paid_at, late_fee_payment_method
CREATE TABLE late_fees (
    rental_id INT PRIMARY KEY REFERENCES rentals(rental_id) ON DELETE CASCADE,
    late_fee_amount NUMERIC(12,2) CHECK (late_fee_amount >= 0),
    late_fee_paid_at TIMESTAMPTZ,
    late_fee_payment_method VARCHAR(20) CHECK (late_fee_payment_method IN ('Cash', 'QRIS')),
    CONSTRAINT chk_late_fee_payment_consistency CHECK (
        (late_fee_paid_at IS NULL) = (late_fee_payment_method IS NULL)
    )
);

-- Dari rental_extension • extension_id, rental_id, extra_days, status, payment_proof_url, created_at, reviewed_at, reviewed_by
CREATE TABLE rental_extensions (
    extension_id SERIAL PRIMARY KEY,
    rental_id INT NOT NULL REFERENCES rentals(rental_id),
    extra_days INT NOT NULL CHECK (extra_days BETWEEN 1 AND 6),
    status VARCHAR(25) NOT NULL
        DEFAULT 'PendingPayment'
        CHECK (status IN (
        'PendingPayment',
        'AwaitingVerification',
        'Approved',
        'Rejected',
        'Expired'
        )),
    payment_proof_url VARCHAR(255),
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    reviewed_at TIMESTAMPTZ,
    reviewed_by BIGINT REFERENCES users(id),
    CONSTRAINT chk_extension_review CHECK (
        (
            status IN ('Approved', 'Rejected')
                AND reviewed_at IS NOT NULL
                AND reviewed_by IS NOT NULL
        )
        OR
        (
            status IN (
                'PendingPayment',
                'AwaitingVerification',
                'Expired'
            )
            AND reviewed_at IS NULL
            AND reviewed_by IS NULL
        )
    ),
    CONSTRAINT chk_extension_proof CHECK (
        status NOT IN (
            'AwaitingVerification',
            'Approved'
        )
        OR payment_proof_url IS NOT NULL
    )
);
CREATE UNIQUE INDEX uq_users_email_lower ON users (lower(email));
CREATE INDEX idx_booking_customer ON bookings(customer_id);
CREATE INDEX idx_booking_fulfillment ON bookings(fulfillment_status);
CREATE INDEX idx_rental_booking ON rentals (booking_id);
CREATE INDEX idx_rental_device ON rentals (device_id);
CREATE INDEX idx_rental_status ON rentals (rental_status);
CREATE INDEX idx_rental_start ON rentals (start_time);
CREATE UNIQUE INDEX uq_active_rental_extension ON rental_extensions(rental_id)
WHERE status IN (
    'PendingPayment',
    'AwaitingVerification'
);
CREATE INDEX idx_extension_status ON rental_extensions(status);

-- Simpan booking dan pengiriman dalam satu transaksi. FK diperiksa saat COMMIT.
ALTER TABLE bookings ADD CONSTRAINT booking_requires_delivery
    FOREIGN KEY (booking_id) REFERENCES deliveries(booking_id)
    DEFERRABLE INITIALLY DEFERRED;
CREATE INDEX idx_devices_category_status ON devices(category, status);
CREATE INDEX idx_rental_schedule ON rentals(device_id, start_time);
CREATE INDEX idx_extension_rental ON rental_extensions(rental_id);

-- Tampilan baca untuk membandingkan 74 kolom dengan tabel asli.
-- Saat impor, buat satu baris deliveries per booking, termasuk ongkir nol.
-- Identitas dan refund yang belum ada tampil dengan status default lama.
-- Jangan isi late_fee_amount historis dengan nol bila nominalnya belum diketahui.
-- Persetujuan perpanjangan harus memperbarui duration_hours dalam transaksi yang sama.
-- Indeks jadwal mempercepat pencarian. Tetap kunci unit dan cek konflik saat menulis.

CREATE VIEW legacy_users WITH (security_invoker = true) AS
SELECT
    b.user_id,
    b.role,
    b.full_name,
    b.phone,
    b.email,
    b.username,
    b.address,
    b.password_hash,
    b.recovery_pin_hash,
    x.identity_doc_type,
    x.identity_doc_url,
    COALESCE(x.identity_status, 'Missing'::varchar) AS identity_status,
    x.identity_reject_reason,
    x.identity_verified_at,
    x.identity_verified_by
FROM users b
LEFT JOIN user_identities x USING (user_id);

CREATE VIEW legacy_device WITH (security_invoker = true) AS
SELECT
    b.device_id,
    b.device_name,
    b.category,
    b.serial_number,
    b.price_per_day,
    b.status
FROM devices b;

CREATE VIEW legacy_booking WITH (security_invoker = true) AS
SELECT
    b.booking_id,
    b.booking_code,
    b.customer_id,
    b.staff_id,
    b.fulfillment_status,
    b.scheduled_at,
    x.shipped_at,
    x.shipping_cost,
    b.completed_at,
    b.created_at,
    b.cancel_reason,
    b.cancelled_at,
    x.address_snapshot,
    x.delivery_latitude,
    x.delivery_longitude,
    x.delivery_distance_meters,
    x.delivery_duration_seconds,
    b.additional_notes
FROM bookings b
JOIN deliveries x USING (booking_id);

CREATE VIEW legacy_payment WITH (security_invoker = true) AS
SELECT
    b.payment_id,
    b.booking_id,
    b.payment_method,
    b.payment_status,
    b.payment_expires_at,
    b.payment_proof_url,
    b.payment_verified_at,
    b.paid_at,
    COALESCE(x.refund_status, 'NotRequired'::varchar) AS refund_status,
    x.refund_amount,
    x.refund_received_at,
    x.refunded_at,
    x.refunded_by,
    x.refund_note
FROM payments b
LEFT JOIN refunds x USING (payment_id);

CREATE VIEW legacy_rental WITH (security_invoker = true) AS
SELECT
    b.rental_id,
    b.booking_id,
    b.device_id,
    b.start_time,
    b.duration_hours,
    b.price_per_day,
    b.rental_status,
    b.rented_at,
    b.overdue_at,
    b.returned_at,
    b.condition_at_return,
    x.late_fee_paid_at,
    x.late_fee_payment_method
FROM rentals b
LEFT JOIN late_fees x USING (rental_id);

CREATE VIEW legacy_rental_extension WITH (security_invoker = true) AS
SELECT
    b.extension_id,
    b.rental_id,
    b.extra_days,
    b.status,
    b.payment_proof_url,
    b.created_at,
    b.reviewed_at,
    b.reviewed_by
FROM rental_extensions b;

CREATE VIEW v_rental
WITH (security_invoker = true) AS
    SELECT
        r.*,
        start_time + duration_hours * INTERVAL '1 hour' AS end_time,
        ((duration_hours / 24.0) * price_per_day)::NUMERIC(12, 2) AS total_cost
    FROM legacy_rental r;

CREATE VIEW v_rental_financials
WITH (security_invoker = true) AS
SELECT
    r.*,
    COALESCE(e.extra_days, 0) AS extension_days,
    r.duration_hours / 24 - COALESCE(e.extra_days, 0) AS initial_days,
    ((r.duration_hours / 24 - COALESCE(e.extra_days, 0)) * r.price_per_day)::NUMERIC(12, 2) AS initial_cost,
    (COALESCE(e.extra_days, 0) * r.price_per_day)::NUMERIC(12, 2) AS extension_cost
FROM v_rental r
LEFT JOIN (
    SELECT rental_id, SUM(extra_days) AS extra_days
    FROM legacy_rental_extension
    WHERE status = 'Approved'
    GROUP BY rental_id
) e ON e.rental_id = r.rental_id;

CREATE VIEW v_booking_summary
WITH (security_invoker = true) AS
SELECT
    b.booking_id,
    b.booking_code,
    b.customer_id,
    b.fulfillment_status,
    b.created_at,
    b.scheduled_at,
    b.shipping_cost,
    p.payment_method,
    p.payment_status,
    p.payment_expires_at,
    COALESCE(r.rental_subtotal, 0) AS rental_subtotal,
    (COALESCE(r.rental_subtotal, 0) + b.shipping_cost)::NUMERIC(12, 2) AS total_cost,
    COALESCE(r.total_units, 0) AS total_units
FROM legacy_booking b
    JOIN legacy_payment p ON p.booking_id = b.booking_id
    LEFT JOIN (
        SELECT
            booking_id,
            SUM(total_cost) AS rental_subtotal,
            COUNT(*) AS total_units
        FROM v_rental
        GROUP BY booking_id
    ) r ON r.booking_id = b.booking_id;

-- Pemeriksaan jumlah kolom pada enam tampilan kompatibilitas.
DO $$
BEGIN
    IF (SELECT count(*) FROM information_schema.columns
        WHERE table_schema = 'novaps_v2'
          AND table_name IN ('legacy_users','legacy_device','legacy_booking',
                             'legacy_payment','legacy_rental','legacy_rental_extension')) <> 74 THEN
        RAISE EXCEPTION 'Pemetaan kolom lama tidak lengkap';
    END IF;
END;
$$;

CREATE TABLE donation_requests (
    id integer(11) NOT NULL AUTO_INCREMENT,
    user_id integer(11) NOT NULL,
    title varchar(255) NOT NULL,
    description text NOT NULL,
    category varchar(255) NOT NULL,
    target_amount numeric NOT NULL,
    current_amount numeric NOT NULL,
    status varchar(255) NOT NULL DEFAULT pending,
    created_at datetime,
    updated_at datetime,
    PRIMARY KEY(id)
)
CREATE TABLE donations (
    id integer(11) NOT NULL AUTO_INCREMENT,
    donation_request_id integer(11) NOT NULL,
    donor_id integer(11) NOT NULL,
    amount numeric NOT NULL,
    message text,
    created_at datetime,
    updated_at datetime,
    PRIMARY KEY(id)
)
CREATE TABLE identity_verifications (
    id integer(11) NOT NULL AUTO_INCREMENT,
    user_id integer(11) NOT NULL,
    status varchar(255) NOT NULL DEFAULT pending,
    rejection_reason text,
    reviewed_by integer(11),
    reviewed_at datetime,
    created_at datetime,
    updated_at datetime,
    PRIMARY KEY(id)
)
CREATE TABLE media (
    id integer(11) NOT NULL AUTO_INCREMENT,
    model_type varchar(255) NOT NULL,
    model_id integer(11) NOT NULL,
    uuid varchar(255),
    collection_name varchar(255) NOT NULL,
    name varchar(255) NOT NULL,
    file_name varchar(255) NOT NULL,
    mime_type varchar(255),
    disk varchar(255) NOT NULL,
    conversions_disk varchar(255),
    size integer(11) NOT NULL,
    manipulations text NOT NULL,
    custom_properties text NOT NULL,
    generated_conversions text NOT NULL,
    responsive_images text NOT NULL,
    order_column integer(11),
    created_at datetime,
    updated_at datetime,
    PRIMARY KEY(id)
)
CREATE TABLE notifications (

)
CREATE TABLE personal_access_tokens (
    id integer(11) NOT NULL AUTO_INCREMENT,
    tokenable_type varchar(255) NOT NULL,
    tokenable_id integer(11) NOT NULL,
    name text NOT NULL,
    token varchar(255) NOT NULL,
    abilities text,
    last_used_at datetime,
    expires_at datetime,
    created_at datetime,
    updated_at datetime,
    PRIMARY KEY(id)
)
CREATE TABLE users (
    id integer(11) NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    email varchar(255) NOT NULL,
    email_verified_at datetime,
    password varchar(255) NOT NULL,
    remember_token varchar(255),
    current_team_id integer(11),
    profile_photo_path varchar(255),
    created_at datetime,
    updated_at datetime,
    two_factor_secret text,
    two_factor_recovery_codes text,
    two_factor_confirmed_at datetime,
    phone varchar(255),
    birth_date date,
    is_admin tinyint(1) NOT NULL,
    PRIMARY KEY(id)
)
ALTER TABLE donation_requests ADD FOREIGN KEY (id) REFERENCES donations (donation_request_id)
ALTER TABLE donation_requests ADD FOREIGN KEY (id) REFERENCES media (model_id)
ALTER TABLE donation_requests ADD FOREIGN KEY (user_id) REFERENCES users (id)
ALTER TABLE donations ADD FOREIGN KEY (donor_id) REFERENCES users (id)
ALTER TABLE identity_verifications ADD FOREIGN KEY (id) REFERENCES media (model_id)
ALTER TABLE identity_verifications ADD FOREIGN KEY (reviewed_by) REFERENCES users (id)
ALTER TABLE notifications ADD FOREIGN KEY (notifiable_id) REFERENCES users (id)
ALTER TABLE personal_access_tokens ADD FOREIGN KEY (tokenable_id) REFERENCES users (id)
--
-- tblreports
--
DROP TABLE IF EXISTS `tblreports`;
CREATE TABLE IF NOT EXISTS `tblreports`
(
    id                bigint unsigned auto_increment
    primary key,
    uuid              varchar(36)                                                                         not null,
    name              varchar(255)                                                                        not null,
    language          enum ('R', 'SQL')                                         default 'SQL'             not null,
    language_version  varchar(50)                                               default null              null,
    configuration     json                                                                                not null,
    status            enum ('draft', 'prepared', 'building', 'ready', 'failed') default 'draft'           not null,
    active            tinyint(1)                                                default 1                 not null,
    messages          text                                                                                null,
    last_build_job_id bigint unsigned                                                                     null,
    created_at        datetime                                                  default CURRENT_TIMESTAMP not null,
    created_by        bigint                                                                              not null,
    updated_at        datetime                                                                            null,
    updated_by        bigint                                                                              null,
    public            tinyint(1)                                                default 0                 null,
) ENGINE=INNODB;

CREATE UNIQUE INDEX `uindex__tblreports_uuid` ON `tblreports` (`uuid`);
CREATE UNIQUE INDEX `uindex__tblreports_name` ON `tblreports` (`name`);
CREATE INDEX `index__tblreports_language` ON tblreports (`language`);
CREATE INDEX `index__tblreports_status` ON tblreports (`status`);
CREATE INDEX `index__tblreports_active` ON tblreports (`active`);
CREATE INDEX `index__tblreports_last_build_job` ON tblreports (`last_build_job_id`);

--
-- tblreport_jobs
--
DROP TABLE IF EXISTS `tblreport_jobs`;
CREATE TABLE IF NOT EXISTS `tblreport_jobs`
(
    `id` bigint(20) unsigned auto_increment,
    `uuid` varchar (36) not null,
    `report_id` bigint(20) unsigned null,
    `institute_id` bigint(20) unsigned null,
    `type` enum('unknown', 'build', 'packages', 'start', 'status', 'stop', 'delete-job', 'delete-image','csv2rds') default 'unknown' not null,
    `status` enum('unknown', 'created', 'running', 'finished', 'failed') default 'unknown' not null,
    `async` tinyint(1) default 0 not null,
    `request` json default null null,
    `response` json default null null,
    `messages` text default null null,
    `created_at` datetime default CURRENT_TIMESTAMP not null,
    `created_by` bigint(20) not null,
    `updated_at` datetime default null null,
    `updated_by` bigint(20) default null null,
    `started_at` datetime default null null,
    `finished_at` datetime default null null,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`report_id`) references `tblreports` (`id`)
        on delete cascade
        on update cascade
) ENGINE=INNODB;

CREATE UNIQUE INDEX `uindex__tblreport_jobs_uuid` ON `tblreport_jobs` (`uuid`);
CREATE INDEX `index__tblreport_jobs_report` ON tblreport_jobs (`report_id`);
CREATE INDEX `index__tblreport_jobs_institute` ON tblreport_jobs (`institute_id`);
CREATE INDEX `index__tblreport_jobs_type` ON tblreport_jobs (`type`);
CREATE INDEX `index__tblreport_jobs_status` ON tblreport_jobs (`status`);

ALTER TABLE `tblreports`
    ADD CONSTRAINT `tblreports_tblreport_jobs__fk`
        FOREIGN KEY (`last_build_job_id`) REFERENCES `tblreport_jobs` (`id`)
            ON UPDATE cascade
            ON DELETE set null
;

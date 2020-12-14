--
-- reports
--
DROP TABLE IF EXISTS `reports`;
CREATE TABLE IF NOT EXISTS `reports`
(
    id                bigint unsigned auto_increment,
    uuid              varchar(36)                                                                         not null,
    name              varchar(255)                                                                        not null,
    language          enum ('R', 'SQL')                                         default 'SQL'             not null,
    language_version  varchar(50)                                               default null              null,
    configuration     json                                                      default null              null,
    status            enum ('draft', 'prepared', 'building', 'ready', 'failed') default 'draft'           not null,
    active            tinyint(1)                                                default 1                 not null,
    public            tinyint(1)                                                default 0                 null,
    messages          text                                                      default null              null,
    last_build_job_id bigint(20) unsigned                                       default null              null,
    created_at        datetime                                                  default CURRENT_TIMESTAMP not null,
    created_by        bigint(20)                                                                          not null,
    updated_at        datetime                                                  default null              null,
    updated_by        bigint(20)                                                default null              null,
    PRIMARY KEY (`id`)
) ENGINE = INNODB;

CREATE UNIQUE INDEX `uindex__reports_uuid` ON `reports` (`uuid`);
CREATE UNIQUE INDEX `uindex__reports_name` ON `reports` (`name`);
CREATE INDEX `index__reports_language` ON `reports` (`language`);
CREATE INDEX `index__reports_status` ON `reports` (`status`);
CREATE INDEX `index__reports_active` ON `reports` (`active`);
CREATE INDEX `index__reports_public` ON `reports` (`public`);
CREATE INDEX `index__reports_last_build_job` ON `reports` (`last_build_job_id`);

--
-- report_jobs
--
DROP TABLE IF EXISTS `report_jobs`;
CREATE TABLE IF NOT EXISTS `report_jobs`
(
    `id`           bigint(20) unsigned auto_increment,
    `uuid`         varchar(36)                                                                                                                        not null,
    `report_id`    bigint(20) unsigned                                                                                                                null,
    `institute_id` bigint(20) unsigned                                                                                                                null,
    `type`         enum ('unknown', 'build', 'packages', 'start', 'status', 'stop', 'delete-job', 'delete-image','csv2rds') default 'unknown'         not null,
    `status`       enum ('unknown', 'created', 'running', 'finished', 'failed')                                             default 'unknown'         not null,
    `async`        tinyint(1)                                                                                               default 0                 not null,
    `request`      json                                                                                                     default null              null,
    `response`     json                                                                                                     default null              null,
    `messages`     text                                                                                                     default null              null,
    `created_at`   datetime                                                                                                 default CURRENT_TIMESTAMP not null,
    `created_by`   bigint(20)                                                                                                                         not null,
    `updated_at`   datetime                                                                                                 default null              null,
    `updated_by`   bigint(20)                                                                                               default null              null,
    `started_at`   datetime                                                                                                 default null              null,
    `finished_at`  datetime                                                                                                 default null              null,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`report_id`) references `reports` (`id`)
        on delete cascade
        on update cascade
) ENGINE = INNODB;

CREATE UNIQUE INDEX `uindex__report_jobs_uuid` ON `report_jobs` (`uuid`);
CREATE INDEX `index__report_jobs_report` ON `report_jobs` (`report_id`);
CREATE INDEX `index__report_jobs_institute` ON `report_jobs` (`institute_id`);
CREATE INDEX `index__report_jobs_type` ON `report_jobs` (`type`);
CREATE INDEX `index__report_jobs_status` ON `report_jobs` (`status`);

ALTER TABLE `reports`
    ADD CONSTRAINT `reports_report_jobs__fk`
        FOREIGN KEY (`last_build_job_id`) REFERENCES `report_jobs` (`id`)
            ON UPDATE cascade
            ON DELETE set null
;

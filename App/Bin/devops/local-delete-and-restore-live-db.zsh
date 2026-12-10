#!/bin/zsh

set -euo pipefail

REMOTE_HOST="user@server.url.or.ip"
REMOTE_FILEPATH="/path/to/backup/folder/in/remote/server/"

LOCAL_DATABASE_USER="local_db_user"
LOCAL_DATABASE_PASS="local_db_pass"

DATABASE_BASE_NAME="database_name"
LOCAL_FILEPATH="$HOME/code/db-backups/"
MYDIR="$(dirname "$(which "$0")")"

if [[ $(date -u '+%M') -ge 25 ]]
then
  FILENAME_DATE=$(date -u '+%Y-%m-%d_%Hh')20m
else
  FILENAME_DATE=$(date -u -v-1H '+%Y-%m-%d_%Hh')20m
fi

CORE_BACKUP_FILENAME="backup_${DATABASE_BASE_NAME}_core_${FILENAME_DATE}"
CORE_COMPRESSED_FILENAME="${CORE_BACKUP_FILENAME}.sql.gz"

ANALYTICS_BACKUP_FILENAME="backup_${DATABASE_BASE_NAME}_analytics_${FILENAME_DATE}"
ANALYTICS_COMPRESSED_FILENAME="${ANALYTICS_BACKUP_FILENAME}.sql.gz"

MAILER_BACKUP_FILENAME="backup_${DATABASE_BASE_NAME}_mailer_${FILENAME_DATE}"
MAILER_COMPRESSED_FILENAME="${MAILER_BACKUP_FILENAME}.sql.gz"

if  [ ! -f "${LOCAL_FILEPATH}${CORE_COMPRESSED_FILENAME}" ]
then
  echo "Getting latest database backup: ${REMOTE_FILEPATH}${CORE_COMPRESSED_FILENAME}"
  if ! scp ${REMOTE_HOST}:${REMOTE_FILEPATH}"${CORE_COMPRESSED_FILENAME}" "${LOCAL_FILEPATH}${CORE_COMPRESSED_FILENAME}"
  then
    echo "Error retrieving latest database backup. Aborting..."
    exit
  fi
fi

echo "Decompressing database backup..."
if ! gzip -dkf "${LOCAL_FILEPATH}${CORE_COMPRESSED_FILENAME}"
then
  rm "${LOCAL_FILEPATH}${CORE_BACKUP_FILENAME}.sql"
  echo "Error decompressing database backup. Aborting..."
  exit
fi

if [[ $# -gt 0 ]] && [[ "$1" == "--all" ]]
then
  if  [ ! -f "${LOCAL_FILEPATH}${ANALYTICS_COMPRESSED_FILENAME}" ]
  then
    echo "Getting latest database backup: ${REMOTE_FILEPATH}${ANALYTICS_COMPRESSED_FILENAME}"
    if ! scp ${REMOTE_HOST}:${REMOTE_FILEPATH}"${ANALYTICS_COMPRESSED_FILENAME}" "${LOCAL_FILEPATH}${ANALYTICS_COMPRESSED_FILENAME}"
    then
      echo "Error retrieving latest database backup. Aborting..."
      exit
    fi
  fi

  echo "Decompressing database backup..."
  if ! gzip -dkf "${LOCAL_FILEPATH}${ANALYTICS_COMPRESSED_FILENAME}"
  then
    rm "${LOCAL_FILEPATH}${ANALYTICS_BACKUP_FILENAME}.sql"
    echo "Error decompressing database backup. Aborting..."
    exit
  fi

  if  [ ! -f "${LOCAL_FILEPATH}${MAILER_COMPRESSED_FILENAME}" ]
  then
    echo "Getting latest database backup: ${REMOTE_FILEPATH}${MAILER_COMPRESSED_FILENAME}"
    if ! scp ${REMOTE_HOST}:${REMOTE_FILEPATH}"${MAILER_COMPRESSED_FILENAME}" "${LOCAL_FILEPATH}${MAILER_COMPRESSED_FILENAME}"
    then
      echo "Error retrieving latest database backup. Aborting..."
      exit
    fi
  fi

  echo "Decompressing database backup..."
  if ! gzip -dkf "${LOCAL_FILEPATH}${MAILER_COMPRESSED_FILENAME}"
  then
    rm "${LOCAL_FILEPATH}${MAILER_BACKUP_FILENAME}.sql"
    echo "Error decompressing database backup. Aborting..."
    exit
  fi
fi

#if ! rm "${COMPRESSED_FILENAME}"
#then
#  rm "${BACKUP_FILENAME}.sql"
#  echo "Error removing the downloaded database backup file after decompressing. Aborting..."
#  exit
#fi

echo "Deleting database tables and content..."
if ! php "$MYDIR"/../../../Core/Bin/core_migrate_db.php install
then
  echo "Error deleting database tables and content. Aborting..."
  exit
fi

export PATH=${PATH}:/usr/local/mysql/bin/

echo "Restoring database: mysql -u ${LOCAL_DATABASE_USER} -p'${LOCAL_DATABASE_PASS}' ${DATABASE_BASE_NAME}_core ${LOCAL_FILEPATH}/${CORE_BACKUP_FILENAME}.sql"
if ! mysql -u ${LOCAL_DATABASE_USER} -p"${LOCAL_DATABASE_PASS}" "${DATABASE_BASE_NAME}_core" < "${LOCAL_FILEPATH}${CORE_BACKUP_FILENAME}.sql"
then
  rm "${LOCAL_FILEPATH}${CORE_BACKUP_FILENAME}.sql"
  echo "Error restoring database. Aborting..."
  exit
fi

rm "${LOCAL_FILEPATH}${CORE_BACKUP_FILENAME}.sql"

if [[ $# -gt 0 ]] && [[ "$1" == "--all" ]]
then
  echo "Restoring database: mysql -u ${LOCAL_DATABASE_USER} -p'${LOCAL_DATABASE_PASS}' ${DATABASE_BASE_NAME}_analytics ${LOCAL_FILEPATH}/${ANALYTICS_BACKUP_FILENAME}.sql"
  if ! mysql -u ${LOCAL_DATABASE_USER} -p"${LOCAL_DATABASE_PASS}" "${DATABASE_BASE_NAME}_analytics" < "${LOCAL_FILEPATH}${ANALYTICS_BACKUP_FILENAME}.sql"
  then
    rm "${LOCAL_FILEPATH}${ANALYTICS_BACKUP_FILENAME}.sql"
    echo "Error restoring database. Aborting..."
    exit
  fi

  rm "${LOCAL_FILEPATH}${ANALYTICS_BACKUP_FILENAME}.sql"

  echo "Restoring database: mysql -u ${LOCAL_DATABASE_USER} -p'${LOCAL_DATABASE_PASS}' ${DATABASE_BASE_NAME}_mailer ${LOCAL_FILEPATH}/${MAILER_BACKUP_FILENAME}.sql"
  if ! mysql -u ${LOCAL_DATABASE_USER} -p"${LOCAL_DATABASE_PASS}" "${DATABASE_BASE_NAME}_mailer" < "${LOCAL_FILEPATH}${MAILER_BACKUP_FILENAME}.sql"
  then
    rm "${LOCAL_FILEPATH}${MAILER_BACKUP_FILENAME}.sql"
    echo "Error restoring database. Aborting..."
    exit
  fi

  rm "${LOCAL_FILEPATH}${MAILER_BACKUP_FILENAME}.sql"
fi

zsh "$MYDIR"/../../../Core/Bin/devops/migrate.sh

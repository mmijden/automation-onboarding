#!/bin/bash

# Voer het curl commando uit en sla de output op.
# De output van jq kan dubbele aanhalingstekens bevatten, die we verwijderen.
output=$(curl -s http://000-t-web-development:3001/api/status-page/heartbeat/statusonboardingsapps | jq '.heartbeatList["1"] | .[-1].status' | tr -d '"')

# Controleer of de output gelijk is aan "0"
if [[ "$output" == "0" ]]; then
  echo "Status is 0. Zabbix-actie wordt geblokkeerd (exit code 1)."
  exit 1
else
  echo "Status is niet 0 (huidige status: $output). Normale uitvoering (exit code 0)."
  exit 0
fi



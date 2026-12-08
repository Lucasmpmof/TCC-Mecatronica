#ifdef PLATFORMIO
#include <Arduino.h>
#include "../config.h"

void pararComFalha(const char *motivo);
#include "../braco.ino"
#include "../sensor_cor.ino"
#include "../esp32-triagem.ino"
#endif
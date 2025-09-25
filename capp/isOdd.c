#include "isOdd.h"
#include <stdio.h>

int isOdd(int num)
{
    if (num % 2 != 0){
        printf("%d is odd.", num);
    } else {
        printf("%d is even.", num);
    }
    return 0;
}
#include "isOdd.h"
#include <stdio.h>

int main(void) {
    int num;
    printf("Enter an integer: ");
    if (scanf("%d", &num) != 1) {
        fprintf(stderr, "Error: please enter a valid integer.\n");
        return 1;
    }
    (void)isOdd(num);
    return 0;
}

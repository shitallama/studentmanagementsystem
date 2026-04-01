#include<stdio.h>
#include<conio.h>
void add();
void update();
void deletee();
void search();
struct student
{
	int roll;
	char name[20];
};
void main()
{
	int choice;
	while (choice!=5)
	{
		printf("\nStudent record management\n");
		printf("1. Add student record\n");
		printf("2. Search student record\n");
		printf("3. Update student record\n");
		printf("4. Delete student record\n");
		printf("5. Exit\n");
		printf("______________________\n");
		
		scanf("%d",&choice);
		switch(choice)
		{
			case 1:
				add();
				break;
				
				case 2:
					search();
					printf("\n\t\t\t Enter any key to continue");
					getch();
					break;
					
					case 3:
						update();
						break;
						
						case 4:
							deletee();
							break;
		}
	}
}
void add()
{
	char a;
	FILE *fp;
	struct student add;
	do
	{
		system("cls");
		fp=fopen("student.txt","a");
		printf("\nAdd student record\n");
		printf("Enter Roll number:\t");
		scanf("%d",&add.roll);
		printf("Enter Students Name:");
		scanf("%[^\n]",&add.name);
		fwrite(&add, sizeof(struct student),1,fp);
		fclose(fp);
		printf("Record Successfully added\n");
		printf("==========\n");
		printf("Do you want to add more\n");
		scanf("%c",&a);
	}while(a=='y'||a=='Y');
}
